<?php
require __DIR__ . '/../app/config/database.php';
require __DIR__ . '/../app/core/Model.php';
require __DIR__ . '/../app/core/Controller.php';
require __DIR__ . '/../app/controllers/DashboardController.php';

session_start();
$_GET['role'] = $argv[1] ?? 'Encargados';
$_GET['q'] = $argv[2] ?? '';
$_GET['page'] = $argv[3] ?? 1;
$_GET['per_page'] = $argv[4] ?? 10;

ob_start();
(new DashboardController())->usersAjax();
$out = ob_get_clean();
file_put_contents(__DIR__ . '/debug_usersajax_out.json', $out);
echo "Wrote output to scripts/debug_usersajax_out.json\n";
