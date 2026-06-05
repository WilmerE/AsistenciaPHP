<?php
require __DIR__ . '/../app/config/database.php';
require __DIR__ . '/../app/core/Model.php';
require __DIR__ . '/../app/models/AuthUser.php';
$m = new AuthUser();
$db = $m->getDb();
$s = $db->prepare('SELECT id, username, email, avatar, avatar_small, avatar_medium, avatar_large FROM auth_user WHERE email = ? LIMIT 1');
$s->execute(['testui@example.test']);
$r = $s->fetch(PDO::FETCH_ASSOC);
echo json_encode($r) . PHP_EOL;
?>