<?php
require __DIR__ . '/app/config/database.php';
$db = Database::getInstance();
$uname='ui_admin_'.uniqid();
$pwd='adminpass123';
$hash=password_hash($pwd,PASSWORD_DEFAULT);
$email=$uname.'@example.test';
$stmt=$db->prepare('INSERT INTO auth_user (username,password,email,first_name,last_name,fecha_nacimiento,genero,is_staff,is_active,is_superuser) VALUES (?,?,?,?,?,?,?,?,?,?)');
$stmt->execute([$uname,$hash,$email,'UI','Admin','1980-01-01','M',1,1,1]);
$uid=$db->lastInsertId();
$dpi = (string)rand(1000000000000,9999999999999);
$db->prepare('INSERT INTO administrador (user_ptr_id,dpi) VALUES (?,?)')->execute([$uid,$dpi]);
echo json_encode(['id'=>$uid,'username'=>$uname,'password'=>$pwd]) . PHP_EOL;
