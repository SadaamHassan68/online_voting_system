<?php
require_once __DIR__ . '/../config/database.php';

echo "<h2>Database Update Tool</h2>";

try {
    // 1. Check if department_id column exists
    $stmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'department_id'");
    $exists = $stmt->fetch();

    if (!$exists) {
        $pdo->exec("ALTER TABLE users ADD COLUMN department_id INT");
        echo "<div style='color:green'>Succesfully added 'department_id' column to 'users' table.</div>";
    } else {
        echo "<div style='color:orange'>Column 'department_id' already exists in 'users' table.</div>";
    }

    // 2. Check Foreign Key (A bit harder to check reliably cross-db, but we can try adding it if not exists or just catch error)
    // Simplified: Try to add constraint, if fails, assume it exists or constraint violation.
    try {
        $pdo->exec("ALTER TABLE users ADD CONSTRAINT fk_user_department FOREIGN KEY (department_id) REFERENCES departments(id)");
        echo "<div style='color:green'>Successfully added Foreign Key constraint.</div>";
    } catch (PDOException $e) {
        // Code 42000 - Key might already exist
        echo "<div style='color:blue'>Foreign key might already exist or error: " . $e->getMessage() . "</div>";
    }

} catch (PDOException $e) {
    echo "<div style='color:red'>Error: " . $e->getMessage() . "</div>";
}
?>
