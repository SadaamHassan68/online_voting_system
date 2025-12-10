<?php
require_once __DIR__ . '/../config/database.php';
header('Content-Type: text/plain');

function showCreate($pdo, $table) {
    try {
        $stmt = $pdo->query("SHOW CREATE TABLE $table");
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        echo $res['Create Table'] . "\n\n";
    } catch (Exception $e) {
        echo "Error showing $table: " . $e->getMessage() . "\n\n";
    }
}

showCreate($pdo, 'users');
showCreate($pdo, 'elections');
showCreate($pdo, 'candidates');
?>
