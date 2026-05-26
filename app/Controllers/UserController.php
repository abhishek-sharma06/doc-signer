<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Core\Database;
use PDO;

class UserController extends Controller {
    public function __construct() {
        // [BEGINNER EXPLANATION] 
        // Think of this like a bouncer at a club. Every time someone tries to do ANY user action,
        // this code runs first. It checks if they have a valid 'user_id' in their session (meaning they logged in).
        // If they don't, we send them straight back to the login page!
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
            $_SESSION['error'] = 'Please log in to access this page.';
            $base = dirname($_SERVER['SCRIPT_NAME']);
            if ($base === '\\' || $base === '/') $base = '';
            header("Location: $base/login");
            exit;
        }
    }

    private function checkProfileCompleted() {
        $userModel = new User();
        $user = $userModel->findById($_SESSION['user_id']);
        if (!$user['profile_completed']) {
            $_SESSION['error'] = 'Please complete your profile to access documents.';
            $this->redirect('/user/profile');
        }
        return $user;
    }

    public function dashboard() {
        $user = $this->checkProfileCompleted();
        
        // Fetch assigned documents
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("
            SELECT da.id as assignment_id, da.status, d.title, d.file_path, d.created_at 
            FROM document_assignments da
            JOIN documents d ON da.document_id = d.id
            WHERE da.user_id = :user_id
            ORDER BY da.assigned_at DESC
        ");
        $stmt->execute(['user_id' => $_SESSION['user_id']]);
        $documents = $stmt->fetchAll();

        $this->view('user/dashboard', ['user' => $user, 'documents' => $documents]);
    }

    public function profile() {
        $userModel = new User();
        $user = $userModel->findById($_SESSION['user_id']);
        $this->view('user/profile', ['user' => $user]);
    }

    public function profileSubmit() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrfToken($_POST['csrf_token'] ?? '');
            
            $phone = trim($_POST['phone']);
            $address = trim($_POST['address']);
            $location = trim($_POST['location']);

            $userModel = new User();
            if ($userModel->updateProfile($_SESSION['user_id'], $phone, $address, $location)) {
                $_SESSION['success'] = 'Profile updated successfully.';
                $this->redirect('/user/dashboard');
            } else {
                $_SESSION['error'] = 'Failed to update profile.';
                $this->redirect('/user/profile');
            }
        }
    }

    public function signDocument($assignment_id) {
        $user = $this->checkProfileCompleted();

        // [BEGINNER EXPLANATION] 
        // The user wants to see the signing page. Before we show it, we look in the database 
        // to make sure this document was actually assigned to THEM, and not someone else.
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("
            SELECT da.id, da.status, d.title, d.file_path 
            FROM document_assignments da
            JOIN documents d ON da.document_id = d.id
            WHERE da.id = :id AND da.user_id = :user_id
        ");
        $stmt->execute(['id' => $assignment_id, 'user_id' => $_SESSION['user_id']]);
        $document = $stmt->fetch();

        // If the document doesn't exist for this user, tell them "access denied".
        if (!$document) {
            $_SESSION['error'] = 'Document not found or access denied.';
            $this->redirect('/user/dashboard');
        }

        // If they already signed it, they can't sign it twice! Send them back.
        if ($document['status'] === 'Signed') {
            $_SESSION['error'] = 'Document is already signed.';
            $this->redirect('/user/dashboard');
        }

        // Everything is good! Show them the HTML page (the "View") so they can sign.
        $this->view('user/sign_document', ['document' => $document, 'user' => $user]);
    }

    public function signDocumentSubmit($assignment_id) {
        // [BEGINNER EXPLANATION] 
        // The user just clicked the "Complete Signing" button.
        // First, we make sure they sent us a POST request (which is how forms send data securely).
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrfToken($_POST['csrf_token'] ?? '');
            
            // We collect the data they sent from the webpage.
            $signature_data = $_POST['signature_data']; // Their drawn signature image
            $photo_data = $_POST['photo_data']; // Their webcam picture
            $location = trim($_POST['location']);

            // If any piece is missing, we stop and tell them they forgot something!
            if (empty($signature_data) || empty($photo_data) || empty($location)) {
                $_SESSION['error'] = 'Please provide signature, photo, and location.';
                $this->redirect("/user/sign/$assignment_id");
            }

            // We open a "Transaction" with the database. This means "do ALL these steps, or do NONE of them".
            // It prevents half-saved data if the server crashes in the middle.
            $db = Database::getInstance()->getConnection();
            $db->beginTransaction();

            try {
                // Generate a random tracking number (like a receipt number at a store)
                $transaction_id = 'TXN-' . strtoupper(bin2hex(random_bytes(4)) . '-' . bin2hex(random_bytes(2)));
                
                // Record what web browser they are using (Chrome, Safari, etc)
                $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
                
                // Record their IP address (their computer's internet ID)
                $ip_address = !empty($_POST['client_ip']) ? trim($_POST['client_ip']) : ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1');

                // Step 1: Save the signature data into the filing cabinet (Database)
                $stmt = $db->prepare("INSERT INTO signatures (assignment_id, transaction_id, signature_data, photo_data, location, ip_address, user_agent) VALUES (:assignment_id, :transaction_id, :signature_data, :photo_data, :location, :ip_address, :user_agent)");
                $stmt->execute([
                    'assignment_id' => $assignment_id,
                    'transaction_id' => $transaction_id,
                    'signature_data' => $signature_data,
                    'photo_data' => $photo_data,
                    'location' => $location,
                    'ip_address' => $ip_address,
                    'user_agent' => $user_agent
                ]);

                // Step 2: Mark the document as "Signed" so they can't sign it again
                $stmt = $db->prepare("UPDATE document_assignments SET status = 'Signed' WHERE id = :id");
                $stmt->execute(['id' => $assignment_id]);

                // Step 3: Write down a history log saying exactly what they did
                $stmt = $db->prepare("INSERT INTO audit_logs (user_id, action, ip_address) VALUES (:user_id, :action, :ip_address)");
                $stmt->execute([
                    'user_id' => $_SESSION['user_id'],
                    'action' => "Signed document assignment $assignment_id",
                    'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'
                ]);

                // Step 4: Everything worked perfectly! Commit (save) the transaction.
                $db->commit();
                $_SESSION['success'] = 'Document signed successfully.';
                $this->redirect('/user/dashboard');

            } catch (\Exception $e) {
                $db->rollBack();
                $_SESSION['error'] = 'An error occurred while signing the document.';
                $this->redirect("/user/sign/$assignment_id");
            }
        }
    }

    public function viewReceipt($assignment_id) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("
            SELECT da.id as assignment_id, da.status, da.assigned_at,
                   d.title, d.file_path,
                   u.full_name, u.email, u.phone, u.address,
                   s.transaction_id, s.signature_data, s.photo_data, s.location, s.signed_at,
                   s.ip_address, s.user_agent
            FROM document_assignments da
            JOIN documents d ON da.document_id = d.id
            JOIN users u ON da.user_id = u.id
            LEFT JOIN signatures s ON s.assignment_id = da.id
            WHERE da.id = :id AND da.user_id = :user_id
        ");
        $stmt->execute([
            'id' => $assignment_id,
            'user_id' => $_SESSION['user_id']
        ]);
        $receipt = $stmt->fetch();

        if (!$receipt || $receipt['status'] !== 'Signed') {
            $_SESSION['error'] = 'Signature receipt not found or not yet signed.';
            $this->redirect('/user/dashboard');
        }

        $this->view('receipt', ['receipt' => $receipt]);
    }

    public function declineDocument($assignment_id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/user/dashboard');
        }

        $this->verifyCsrfToken($_POST['csrf_token'] ?? '');

        $reason = trim($_POST['decline_reason'] ?? '');
        if (empty($reason)) {
            $_SESSION['error'] = 'Please provide a reason for declining.';
            $this->redirect("/user/sign/$assignment_id");
        }

        $db = Database::getInstance()->getConnection();

        // Verify ownership & that it is still pending
        $stmt = $db->prepare("SELECT id, status FROM document_assignments WHERE id = :id AND user_id = :user_id");
        $stmt->execute(['id' => $assignment_id, 'user_id' => $_SESSION['user_id']]);
        $assignment = $stmt->fetch();

        if (!$assignment) {
            $_SESSION['error'] = 'Document not found or access denied.';
            $this->redirect('/user/dashboard');
        }

        if ($assignment['status'] !== 'Pending') {
            $_SESSION['error'] = 'Only pending documents can be declined.';
            $this->redirect('/user/dashboard');
        }

        $db->beginTransaction();
        try {
            $stmt = $db->prepare("UPDATE document_assignments SET status = 'Declined', decline_reason = :reason WHERE id = :id");
            $stmt->execute(['reason' => $reason, 'id' => $assignment_id]);

            $stmt = $db->prepare("INSERT INTO audit_logs (user_id, action, ip_address) VALUES (:user_id, :action, :ip_address)");
            $stmt->execute([
                'user_id'    => $_SESSION['user_id'],
                'action'     => "Declined document assignment $assignment_id. Reason: $reason",
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'
            ]);

            $db->commit();
            $_SESSION['warning'] = 'Document declined. The administrator has been notified.';
            $this->redirect('/user/dashboard');
        } catch (\Exception $e) {
            $db->rollBack();
            $_SESSION['error'] = 'An error occurred while declining the document.';
            $this->redirect("/user/sign/$assignment_id");
        }
    }
}
