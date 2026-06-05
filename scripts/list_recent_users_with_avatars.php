<?php
require __DIR__ . '/../app/config/database.php';
require __DIR__ . '/../app/core/Model.php';
require __DIR__ . '/../app/models/AuthUser.php';
$m=new AuthUser(); $db=$m->getDb();
foreach($db->query('SELECT id,username,email,avatar,avatar_small,avatar_medium,avatar_large FROM auth_user ORDER BY id DESC LIMIT 10') as $row) {
    echo json_encode($row) . "\n";
}
?>