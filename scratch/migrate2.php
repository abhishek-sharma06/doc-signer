<?php
$config = require __DIR__ . '/../app/Config/database.php';

try {
    $pdo = new PDO("mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}", $config['user'], $config['password']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Add transaction_id
    $query = $pdo->query("SHOW COLUMNS FROM signatures LIKE 'transaction_id'");
    if (!$query->fetch()) {
        $pdo->exec("ALTER TABLE signatures ADD COLUMN transaction_id VARCHAR(50) NULL UNIQUE");
        echo "SUCCESS: Added transaction_id column to signatures table.\n";
    } else {
        echo "INFO: transaction_id column already exists in signatures table.\n";
    }

    // Add user_agent
    $query = $pdo->query("SHOW COLUMNS FROM signatures LIKE 'user_agent'");
    if (!$query->fetch()) {
        $pdo->exec("ALTER TABLE signatures ADD COLUMN user_agent VARCHAR(255) NULL");
        echo "SUCCESS: Added user_agent column to signatures table.\n";
    } else {
        echo "INFO: user_agent column already exists in signatures table.\n";
    }

    echo "\nMigrations complete.\n";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
