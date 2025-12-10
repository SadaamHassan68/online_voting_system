<?php
require_once __DIR__ . '/config/database.php';

try {
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (student_id, password, role, full_name) VALUES ('admin', '$password', 'admin', 'System Administrator') 
            ON DUPLICATE KEY UPDATE password='$password'";
    $pdo->exec($sql);
    echo "Admin user created successfully (User: admin, Pass: admin123)\n";
} catch (PDOException $e) {
    echo "Error creating admin: " . $e->getMessage() . "\n";
}
