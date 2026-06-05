<?php
$dir = __DIR__ . '/../app/logs';
if (!is_dir($dir)) mkdir($dir,0755,true);
file_put_contents($dir . '/probe.txt', "probe at " . date('c') . "\n");
echo 'wrote';
?>