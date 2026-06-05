<?php
require __DIR__ . '/../app/config/database.php';
require __DIR__ . '/../app/core/Model.php';
require __DIR__ . '/../app/models/AuthUser.php';
$m=new AuthUser(); $db=$m->getDb();
$c = $db->query('SELECT COUNT(*) as c, MAX(id) as maxid FROM auth_user')->fetch();
echo json_encode($c) . PHP_EOL;
?>