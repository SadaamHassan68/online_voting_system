<?php
require_once __DIR__ . '/../config/database.php';
header('Content-Type: text/plain');
try {
    $stmt = $pdo->query("SHOW COLUMNS FROM users");
    $cols = $stmt->fetchAll(PDO::FETCH_COLUMN);
    if (in_array('department_id', $cols)) {
        echo "VERIFICATION_SUCCESS: department_id found.";
    } else {
        echo "VERIFICATION_FAILURE: department_id NOT found.";
    }
} catch (PDOException $e) {
    echo "ERROR: " . $e->getMessage();
}
?>
