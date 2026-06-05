<?php
require __DIR__ . '/../app/config/database.php';
require __DIR__ . '/../app/core/Model.php';
require __DIR__ . '/../app/models/AuthUser.php';
$m=new AuthUser(); $db=$m->getDb();
foreach($db->query('SELECT id,username,email,first_name,last_name,date_joined FROM auth_user ORDER BY id DESC LIMIT 10') as $row) {
    echo json_encode($row) . "\n";
}
?>