<?php
require __DIR__ . '/../app/config/database.php';
require __DIR__ . '/../app/core/Model.php';
require __DIR__ . '/../app/models/AuthUser.php';
require __DIR__ . '/../app/models/Estudiante.php';

$role = $argv[1] ?? 'Encargados';
$q = $argv[2] ?? '';
$page = max(1, (int)($argv[3] ?? 1));
$per = max(10, (int)($argv[4] ?? 10));
$offset = ($page-1)*$per;

$u = new AuthUser();
try{
    $total = $u->countUsersByRole($role, $q);
    $rows = $u->getUsersByRole($role, $q, $offset, $per);
    echo "Total: $total\n";
    echo json_encode(array_slice($rows,0,5));
} catch (Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n" . $e->getTraceAsString();
}
