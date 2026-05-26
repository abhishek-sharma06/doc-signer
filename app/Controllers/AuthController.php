<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller {
    public function login() {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('/user/dashboard');
        }
        $this->view('auth/login');
    }

    public function loginSubmit() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrfToken($_POST['csrf_token'] ?? '');
            
            $email = trim($_POST['email']);
            $password = $_POST['password'];

            $userModel = new User();
            $user = $userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password_hash'])) {
                unset($_SESSION['admin_id']);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = 'user';
                $this->redirect('/user/dashboard');
            } else {
                $_SESSION['error'] = 'Invalid email or password.';
                $this->redirect('/login');
            }
        }
    }

    public function register() {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('/user/dashboard');
        }
        $this->view('auth/register');
    }

    public function registerSubmit() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrfToken($_POST['csrf_token'] ?? '');

            $fullName = trim($_POST['full_name']);
            $email = trim($_POST['email']);
            $password = $_POST['password'];
            $passwordConfirm = $_POST['password_confirm'];

            if ($password !== $passwordConfirm) {
                $_SESSION['error'] = 'Passwords do not match.';
                $this->redirect('/register');
            }

            $userModel = new User();
            if ($userModel->findByEmail($email)) {
                $_SESSION['error'] = 'Email already exists.';
                $this->redirect('/register');
            }

            if ($userModel->create($fullName, $email, $password)) {
                $_SESSION['success'] = 'Registration successful! Please login.';
                $this->redirect('/login');
            } else {
                $_SESSION['error'] = 'Registration failed. Please try again.';
                $this->redirect('/register');
            }
        }
    }

    public function logout() {
        session_destroy();
        $this->redirect('/login');
    }

    public function resetAdminPassword() {
        $db = \App\Core\Database::getInstance()->getConnection();
        $hash = password_hash('admin123', PASSWORD_BCRYPT);
        
        $stmt = $db->query("SELECT id FROM admins WHERE username = 'admin'");
        if ($stmt->fetch()) {
            $db->query("UPDATE admins SET password_hash = '$hash' WHERE username = 'admin'");
            echo "<h2>Success: Admin password reset to 'admin123'</h2>";
        } else {
            $db->query("INSERT INTO admins (username, password_hash) VALUES ('admin', '$hash')");
            echo "<h2>Success: Admin user created with password 'admin123'</h2>";
        }
        $base = dirname($_SERVER['SCRIPT_NAME']);
        if ($base === '\\' || $base === '/') $base = '';
        echo "<p><a href='$base/admin/login'>Click here to go to Admin Login</a></p>";
    }
}
