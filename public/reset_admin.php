<?php
$config = require __DIR__ . '/../app/Config/database.php';

try {
    $pdo = new PDO("mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}", $config['user'], $config['password']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $hash = password_hash('admin123', PASSWORD_BCRYPT);
    
    $stmt = $pdo->prepare("SELECT id FROM admins WHERE username = 'admin'");
    $stmt->execute();
    if ($stmt->fetch()) {
        $update = $pdo->prepare("UPDATE admins SET password_hash = :hash WHERE username = 'admin'");
        $update->execute(['hash' => $hash]);
        echo "<h3>Success: Admin password has been reset to 'admin123'</h3>";
    } else {
        $insert = $pdo->prepare("INSERT INTO admins (username, password_hash) VALUES ('admin', :hash)");
        $insert->execute(['hash' => $hash]);
        echo "<h3>Success: Admin user created with password 'admin123'</h3>";
    }
    
    echo "<p><a href='index.php?url=admin/login'>Click here to go back to login</a></p>";

} catch (Exception $e) {
    echo "<h3>Database Error: " . $e->getMessage() . "</h3>";
    echo "<p>Are you sure you imported the database.sql file into your MySQL database?</p>";
}
