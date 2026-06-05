<?php
require __DIR__ . '/../app/config/database.php';
require __DIR__ . '/../app/core/Model.php';
require __DIR__ . '/../app/models/AuthUser.php';
$m=new AuthUser(); $db=$m->getDb();
$s=$db->prepare('SELECT id FROM administrador WHERE user_ptr_id=? LIMIT 1');
$s->execute([971]); var_export($s->fetch());
?>