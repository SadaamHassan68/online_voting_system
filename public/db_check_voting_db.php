<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=voting_db;charset=utf8mb4', 'root', '');
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "Tables in voting_db: " . implode(", ", $tables);
} catch (Exception $e) {
    echo "Error connecting to voting_db: " . $e->getMessage();
}
?>
