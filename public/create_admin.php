<?php
require_once __DIR__ . '/../config/database.php';

echo "<h2>Admin User Setup</h2>";

try {
    // 1. Ensure Departments Table Exists
    $pdo->exec("CREATE TABLE IF NOT EXISTS departments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        code VARCHAR(10) NOT NULL UNIQUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");
    echo "<div>Departments table checked/created.</div>";

    // 2. Ensure Users Table Exists
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('student', 'admin') NOT NULL DEFAULT 'student',
        full_name VARCHAR(100) NOT NULL,
        department_id INT,
        photo VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (department_id) REFERENCES departments(id)
    ) ENGINE=InnoDB");
    echo "<div>Users table checked/created.</div>";

    // 3. Create Admin User
    $stmt = $pdo->prepare("SELECT count(*) FROM users WHERE role = 'admin'");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $pass = password_hash('admin123', PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (student_id, full_name, password, role) VALUES ('admin', 'System Admin', :pass, 'admin')";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':pass' => $pass]);
        echo "<div style='color:green; font-weight:bold;'>Admin user created successfully.</div>";
    } else {
        echo "<div style='color:blue;'>Admin user already exists.</div>";
    }
    
    echo "<h3>Credentials:</h3>";
    echo "Username: <b>admin</b><br>";
    echo "Password: <b>admin123</b>";

} catch (PDOException $e) {
    echo "<div style='color:red'>Error: " . $e->getMessage() . "</div>";
}
?>
