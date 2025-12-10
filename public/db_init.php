<?php
require_once __DIR__ . '/../config/database.php';

try {
    $sql = file_get_contents(__DIR__ . '/../sql/database_structure.sql');
    
    // Split by semicolon (roughly) to execute statements
    // But PDO can often execute multiple if supported, or we split properly.
    // Simple split might fail on semicolons in strings.
    // Assuming simple structure.
    
    $statements = array_filter(array_map('trim', explode(';', $sql)));

    foreach ($statements as $stmt) {
        if (!empty($stmt)) {
            $pdo->exec($stmt);
        }
    }
    
    echo "Database Initialized Successfully. All tables created.";
    
    // Create Default Admin if not exists
    $pass = password_hash('admin123', PASSWORD_DEFAULT);
    $check = $pdo->query("SELECT count(*) FROM users WHERE role='admin'")->fetchColumn();
    if ($check == 0) {
        $pdo->exec("INSERT INTO users (student_id, full_name, password, role) VALUES ('admin', 'System Admin', '$pass', 'admin')");
        echo " Default admin created.";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
