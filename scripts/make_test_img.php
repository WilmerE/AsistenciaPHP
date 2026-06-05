<?php
if(!is_dir(__DIR__ . '/../uploads/perfiles')) mkdir(__DIR__ . '/../uploads/perfiles',0755,true);
$img = imagecreatetruecolor(200,200);
$bg = imagecolorallocate($img, 60, 140, 200);
$col = imagecolorallocate($img, 255,255,255);
imagefilledrectangle($img,0,0,200,200,$bg);
imagestring($img,5,50,90,'UI TEST',$col);
$path = __DIR__ . '/../uploads/perfiles/ui_test_upload.png';
imagepng($img,$path);
imagedestroy($img);
echo "created $path\n";
?>