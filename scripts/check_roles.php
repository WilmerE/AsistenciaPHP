<?php
require __DIR__ . '/../app/config/database.php';
require __DIR__ . '/../app/core/Model.php';
require __DIR__ . '/../app/models/AuthUser.php';
require __DIR__ . '/../app/models/Administrador.php';
require __DIR__ . '/../app/models/Docente.php';
require __DIR__ . '/../app/models/Encargado.php';
require __DIR__ . '/../app/models/Estudiante.php';

$admin=new Administrador();
$doc=new Docente();
$enc=new Encargado();
$est=new Estudiante();

$ids = [21,23];
foreach ($ids as $id) {
    echo "User $id:\n";
    echo ' isAdmin: '.($admin->existsForUser($id)?'YES':'NO')."\n";
    echo ' isDoc: '.($doc->existsForUser($id)?'YES':'NO')."\n";
    echo ' isEnc: '.($enc->existsForUser($id)?'YES':'NO')."\n";
    echo ' isEst: '.($est->existsForUser($id)?'YES':'NO')."\n\n";
}
