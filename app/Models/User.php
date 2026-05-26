<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class User {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function create($fullName, $email, $password) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare("INSERT INTO users (full_name, email, password_hash) VALUES (:full_name, :email, :password_hash)");
        return $stmt->execute([
            'full_name' => $fullName,
            'email' => $email,
            'password_hash' => $hash
        ]);
    }

    public function updateProfile($id, $phone, $address, $location) {
        $stmt = $this->db->prepare("UPDATE users SET phone = :phone, address = :address, location = :location, profile_completed = 1 WHERE id = :id");
        return $stmt->execute([
            'phone' => $phone,
            'address' => $address,
            'location' => $location,
            'id' => $id
        ]);
    }
}
