<?php
require __DIR__ . '/../app/config/database.php';
require __DIR__ . '/../app/core/Model.php';
require __DIR__ . '/../app/models/AuthUser.php';
$m=new AuthUser(); $db=$m->getDb();
$r = $db->query('SELECT user_ptr_id FROM estudiante LIMIT 1')->fetch(PDO::FETCH_ASSOC);
if ($r) echo $r['user_ptr_id'] . PHP_EOL; else echo "none\n";
?>