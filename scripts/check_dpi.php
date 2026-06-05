<?php
require __DIR__ . '/../app/config/database.php';
$db = Database::getInstance();
foreach (['docente','encargado'] as $t) {
    $stmt = $db->query("SELECT user_ptr_id, dpi FROM $t");
    $rows = $stmt->fetchAll();
    echo strtoupper($t) . "\n";
    foreach ($rows as $r) {
        echo "user_ptr_id={$r['user_ptr_id']} dpi={$r['dpi']}\n";
    }
    echo "\n";
}
