<?php
// Script CLI para listar usuarios agrupados (usa los modelos del proyecto)
require __DIR__ . '/../app/config/database.php';
require __DIR__ . '/../app/core/Model.php';
require __DIR__ . '/../app/models/AuthUser.php';
require __DIR__ . '/../app/models/Estudiante.php';
require __DIR__ . '/../app/models/Administrador.php';
require __DIR__ . '/../app/models/Docente.php';
require __DIR__ . '/../app/models/Encargado.php';

// Instanciar modelos
$userModel = new AuthUser();
$estModel = new Estudiante();

// Agrupar explícitamente por rol
$grouped = [
    'Administradores' => ['name' => 'Administradores', 'users' => []],
    'Docentes' => ['name' => 'Docentes', 'users' => []],
    'Encargados' => ['name' => 'Encargados', 'users' => []],
    'Estudiantes' => ['name' => 'Estudiantes', 'users' => []],
    'Sin grupo' => ['name' => 'Sin grupo', 'users' => []]
];

$allUsers = $userModel->getAll();

// cargar modelos de rol
$adminModel = new Administrador();
$docModel = new Docente();
$encModel = new Encargado();
$estModel = new Estudiante();

foreach ($allUsers as $u) {
    $isAdmin = $adminModel->existsForUser($u['id']);
    $isDocente = $docModel->existsForUser($u['id']);
    $isEncargado = $encModel->existsForUser($u['id']);
    $isEstudiante = $estModel->existsForUser($u['id']);

    $u['avatar'] = $estModel->getAvatarPath($u['id']);

    if ($isAdmin) {
        $grouped['Administradores']['users'][] = $u;
    } elseif ($isDocente) {
        $grouped['Docentes']['users'][] = $u;
    } elseif ($isEncargado) {
        $grouped['Encargados']['users'][] = $u;
    } elseif ($isEstudiante) {
        $grouped['Estudiantes']['users'][] = $u;
    } else {
        $grouped['Sin grupo']['users'][] = $u;
    }
}

// Imprimir resultado
foreach ($grouped as $gid => $g) {
    echo "Grupo: " . $g['name'] . " (" . count($g['users']) . ")\n";
    if (count($g['users']) === 0) {
        echo "  (vacío)\n\n";
        continue;
    }
    foreach ($g['users'] as $u) {
        printf("  - %s %s (usuario: %s, email: %s) avatar: %s\n", $u['first_name'], $u['last_name'], $u['username'], $u['email'] ?? '-', $u['avatar']);
    }
    echo "\n";
}

echo "Done.\n";
