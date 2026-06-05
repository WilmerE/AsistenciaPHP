<?php
require __DIR__ . '/../app/config/database.php';
require __DIR__ . '/../app/core/Model.php';
require __DIR__ . '/../app/models/AuthUser.php';
$dbm = new AuthUser(); $db = $dbm->getDb();
$uname = 'ui_admin_' . uniqid();
$pwd = 'adminpass123';
$hash = password_hash($pwd, PASSWORD_DEFAULT);
$email = $uname . '@example.test';
$first='UI'; $last='Admin'; $fecha='1980-01-01';
$stmt = $db->prepare('INSERT INTO auth_user (username,password,email,first_name,last_name,fecha_nacimiento,genero,is_staff,is_active,is_superuser) VALUES (?,?,?,?,?,?,?,?,?,?)');
$stmt->execute([$uname,$hash,$email,$first,$last,$fecha,'M',1,1,1]);
$uid = $db->lastInsertId();
// create administrador row
$db->prepare('INSERT INTO administrador (user_ptr_id,dpi) VALUES (?,?)')->execute([$uid,'0000000000000']);
echo json_encode(['id'=>$uid,'username'=>$uname,'password'=>$pwd,'email'=>$email]) . PHP_EOL;
?>