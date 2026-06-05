<?php
// scripts/test_avatar_upload.php
// Test rápido para verificar que updateAvatarForUser actualiza auth_user
// Uso: php scripts/test_avatar_upload.php

require __DIR__ . '/../app/config/database.php';
require __DIR__ . '/../app/core/Model.php';
require __DIR__ . '/../app/models/AuthUser.php';

echo "Running avatar upload test...\n";
$dbModel = new AuthUser();
$db = $dbModel->getDb();

// Crear usuario de prueba
$username = 'test_avatar_' . uniqid();
$password = password_hash('test1234', PASSWORD_DEFAULT);
$email = $username . '@example.test';
$first = 'Test';
$last = 'Avatar';
$fecha = date('Y-m-d', strtotime('-20 years'));
$insert = $db->prepare("INSERT INTO auth_user (username, password, email, first_name, last_name, fecha_nacimiento, genero, is_staff, is_active, is_superuser) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$insert->execute([$username, $password, $email, $first, $last, $fecha, 'M', 0, 1, 0]);
$uid = $db->lastInsertId();

echo "Created test user id=$uid\n";

// Generar una imagen PNG simple en uploads/perfiles
$uploadDir = __DIR__ . '/../uploads/perfiles/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
$baseName = 'testimg_' . uniqid();
$orig = $baseName . '.png';
$small = 'small_' . $baseName . '.png';
$medium = 'medium_' . $baseName . '.png';
$large = 'large_' . $baseName . '.png';

$img = imagecreatetruecolor(200,200);
$bg = imagecolorallocate($img, 50, 150, 200);
$col = imagecolorallocate($img, 255,255,255);
imagefilledrectangle($img,0,0,200,200,$bg);
imagestring($img, 5, 20, 90, 'AVATAR', $col);
imagepng($img, $uploadDir . $orig);
imagedestroy($img);

// Crear versiones (small/medium/large)
foreach (['small'=>64,'medium'=>128,'large'=>256] as $k => $size) {
    $src = imagecreatefrompng($uploadDir . $orig);
    $thumb = imagecreatetruecolor($size,$size);
    $w = imagesx($src); $h = imagesy($src);
    imagecopyresampled($thumb, $src, 0,0,0,0,$size,$size,$w,$h);
    imagepng($thumb, $uploadDir . ${$k});
    imagedestroy($thumb);
    imagedestroy($src);
}

// Llamar al helper
$dbModel->updateAvatarForUser($uid, ['avatar'=>$orig,'avatar_small'=>$small,'avatar_medium'=>$medium,'avatar_large'=>$large]);

// Verificar en DB
$stmt = $db->prepare("SELECT avatar, avatar_small, avatar_medium, avatar_large FROM auth_user WHERE id=? LIMIT 1");
$stmt->execute([$uid]);
$r = $stmt->fetch(PDO::FETCH_ASSOC);
if ($r) {
    echo "DB avatar: " . json_encode($r) . "\n";
    $ok = ($r['avatar']==$orig && $r['avatar_small']==$small && $r['avatar_medium']==$medium && $r['avatar_large']==$large);
    echo $ok ? "Test PASSED\n" : "Test FAILED: values mismatch\n";
} else {
    echo "Test FAILED: user not found\n";
}

// Cleanup: opcional, dejar archivos y usuario para inspección
echo "Test finished. Inspect uploads/perfiles/ and DB row auth_user.id=$uid\n";

?>