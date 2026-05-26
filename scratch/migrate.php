<?php
$config = require __DIR__ . '/../app/Config/database.php';

try {
    $pdo = new PDO("mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}", $config['user'], $config['password']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // --- Migration 1: ip_address column on signatures ---
    $query = $pdo->query("SHOW COLUMNS FROM signatures LIKE 'ip_address'");
    if (!$query->fetch()) {
        $pdo->exec("ALTER TABLE signatures ADD COLUMN ip_address VARCHAR(45) NOT NULL DEFAULT '127.0.0.1'");
        echo "SUCCESS: Added ip_address column to signatures table.\n";
    } else {
        echo "INFO: ip_address column already exists in signatures table.\n";
    }

    // --- Migration 2: status ENUM add 'Declined' ---
    $query = $pdo->query("SHOW COLUMNS FROM document_assignments LIKE 'status'");
    $col = $query->fetch(PDO::FETCH_ASSOC);
    if ($col && strpos($col['Type'], 'Declined') === false) {
        $pdo->exec("ALTER TABLE document_assignments MODIFY COLUMN status ENUM('Pending','Signed','Declined') DEFAULT 'Pending'");
        echo "SUCCESS: Added 'Declined' to document_assignments.status ENUM.\n";
    } else {
        echo "INFO: 'Declined' already present in document_assignments.status ENUM.\n";
    }

    // --- Migration 3: decline_reason column ---
    $query = $pdo->query("SHOW COLUMNS FROM document_assignments LIKE 'decline_reason'");
    if (!$query->fetch()) {
        $pdo->exec("ALTER TABLE document_assignments ADD COLUMN decline_reason TEXT NULL");
        echo "SUCCESS: Added decline_reason column to document_assignments.\n";
    } else {
        echo "INFO: decline_reason column already exists in document_assignments.\n";
    }

    echo "\nAll migrations complete.\n";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
