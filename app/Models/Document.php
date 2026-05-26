<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Document {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create($title, $filePath, $uploadedBy) {
        $stmt = $this->db->prepare("INSERT INTO documents (title, file_path, uploaded_by) VALUES (:title, :file_path, :uploaded_by)");
        $stmt->execute([
            'title' => $title,
            'file_path' => $filePath,
            'uploaded_by' => $uploadedBy
        ]);
        return $this->db->lastInsertId();
    }

    public function assignToUser($documentId, $userId) {
        $stmt = $this->db->prepare("INSERT INTO document_assignments (document_id, user_id) VALUES (:document_id, :user_id)");
        return $stmt->execute([
            'document_id' => $documentId,
            'user_id' => $userId
        ]);
    }

    public function getAllAssignments() {
        $stmt = $this->db->query("
            SELECT da.id, da.status, da.assigned_at, da.decline_reason,
                   d.title, d.file_path,
                   u.full_name as user_name, u.email as user_email
            FROM document_assignments da
            JOIN documents d ON da.document_id = d.id
            JOIN users u ON da.user_id = u.id
            ORDER BY da.assigned_at DESC
        ");
        return $stmt->fetchAll();
    }
}
