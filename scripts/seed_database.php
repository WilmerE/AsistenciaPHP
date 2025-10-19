<?php
// scripts/seed_database.php
// Script para poblar la base de datos con datos de prueba.
// Uso: php scripts/seed_database.php [--dry-run] [--truncate]

require __DIR__ . '/../app/config/database.php';
require __DIR__ . '/../app/core/Model.php';
require __DIR__ . '/../app/models/AuthUser.php';
require __DIR__ . '/../app/models/Administrador.php';
require __DIR__ . '/../app/models/Docente.php';
require __DIR__ . '/../app/models/Encargado.php';
require __DIR__ . '/../app/models/Estudiante.php';
require __DIR__ . '/../app/models/EstudianteEncargado.php';

$dry = in_array('--dry-run', $argv);
$truncate = in_array('--truncate', $argv);

// obtener instancia PDO a través del modelo base
$baseModel = new AuthUser();
$db = $baseModel->getDb();

// listas básicas
$firstNames = ['Luis','Carlos','María','Ana','José','Miguel','Carolina','Sofía','Pedro','Juan','Lucía','Diego','Valeria','Cristina','Roberto','Andrés','Isabel','Fernando','Gabriela','Raúl'];
$lastNames = ['González','Rodríguez','Hernández','López','Martínez','Pérez','García','Ramírez','Vargas','Santos','Morales','Flores','Ordoñez','Castillo','Ruiz','Vega','Rojas','Molina','Herrera','Jiménez'];
$userSuffix = function($i){ return 'user' . $i; };

function randName($firstNames, $lastNames) {
    return [ $firstNames[array_rand($firstNames)], $lastNames[array_rand($lastNames)] ];
}

function randomDPI() {
    // DPI plausible de 13 dígitos
    return strval(rand(1000000000000, 9999999999999));
}

function randomEmail($first, $last, $i) {
    $dom = ['example.com','mail.test','school.local'];
    return strtolower($first . '.' . $last) . $i . '@' . $dom[array_rand($dom)];
}

$levels = ['Preprimaria','Primaria','Básico','Diversificado'];

if ($truncate) {
    if ($dry) echo "[DRY] Truncating tables...\n";
    else {
        echo "Truncating tables estudiante_encargado, estudiante, encargado, docente, administrador, auth_user...\n";
        $db->beginTransaction();
        try {
            $db->exec('DELETE FROM estudiante_encargado');
            $db->exec('ALTER TABLE estudiante_encargado AUTO_INCREMENT = 1');
            $db->exec('DELETE FROM estudiante');
            $db->exec('ALTER TABLE estudiante AUTO_INCREMENT = 1');
            $db->exec('DELETE FROM encargado');
            $db->exec('ALTER TABLE encargado AUTO_INCREMENT = 1');
            $db->exec('DELETE FROM docente');
            $db->exec('ALTER TABLE docente AUTO_INCREMENT = 1');
            $db->exec('DELETE FROM administrador');
            $db->exec('ALTER TABLE administrador AUTO_INCREMENT = 1');
            // Nota: no borramos auth_user por seguridad a menos que lo desees explícitamente
            $db->commit();
        } catch (Exception $e) {
            $db->rollBack();
            echo "Error truncando: " . $e->getMessage() . "\n";
            exit(1);
        }
    }
}

// Helpers preparados
$insertUserStmt = $db->prepare("INSERT INTO auth_user (username, password, email, first_name, last_name, fecha_nacimiento, genero, is_staff, is_active, is_superuser) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$insertAdminStmt = $db->prepare("INSERT INTO administrador (user_ptr_id, dpi) VALUES (?, ?)");
$insertDocStmt = $db->prepare("INSERT INTO docente (user_ptr_id, dpi) VALUES (?, ?)");
$insertEncStmt = $db->prepare("INSERT INTO encargado (user_ptr_id, dpi) VALUES (?, ?)");
$insertEstStmt = $db->prepare("INSERT INTO estudiante (user_ptr_id, foto_perfil, foto_perfil_small, foto_perfil_medium, foto_perfil_large, descripcion) VALUES (?, ?, ?, ?, ?, ?)");
$insertEstEncStmt = $db->prepare("INSERT INTO estudiante_encargado (estudiante_id, encargado_id) VALUES (?, ?)");

// statements for direccion/telefono
$insertDireccionStmt = $db->prepare("INSERT INTO direccion (tipo_direccion, direccion, user_id) VALUES (?, ?, ?)");
$insertTelefonoStmt = $db->prepare("INSERT INTO telefono (tipo_telefono, numero, user_id) VALUES (?, ?, ?)");

$counter = 1;
$createdUsers = [];

// crear admins
$toCreateAdmin = 10;
for ($i=0;$i<$toCreateAdmin;$i++) {
    $n = randName($firstNames, $lastNames);
    $username = 'admin_' . strtolower($n[0][0] . $n[1]) . ($counter++);
    $email = randomEmail($n[0], $n[1], $i+1);
    $pwd = password_hash('password123', PASSWORD_DEFAULT);
    $fecha = date('Y-m-d', strtotime('-' . rand(30,60) . ' years'));
    if ($dry) { echo "[DRY] Admin: $username ($email)\n"; }
    else {
        $insertUserStmt->execute([$username, $pwd, $email, $n[0], $n[1], $fecha, 'M', 1, 1, 0]);
        $uid = $db->lastInsertId();
        $insertAdminStmt->execute([$uid, randomDPI()]);
        // agregar direcciones y teléfonos para admin
        $numDirs = rand(0,2);
        for ($d=0;$d<$numDirs;$d++) {
            $tip = ['C','T','O'][array_rand(['C','T','O'])];
            $direccion = ($d==0? 'Residencia ' : 'Trabajo ') . ($n[1] . ' #' . rand(1,500));
            $insertDireccionStmt->execute([$tip, $direccion, $uid]);
        }
        $numTels = rand(1,3);
        for ($t=0;$t<$numTels;$t++) {
            $tt = ['C','T','O'][array_rand(['C','T','O'])];
            $numero = '5' . strval(rand(10000000,99999999));
            $insertTelefonoStmt->execute([$tt, $numero, $uid]);
        }
        $createdUsers[] = ['id'=>$uid,'role'=>'admin'];
    }
}

echo ($dry?"[DRY]":"") . "Admins created: $toCreateAdmin\n";

// crear docentes
$toCreateDoc = 30;
for ($i=0;$i<$toCreateDoc;$i++) {
    $n = randName($firstNames, $lastNames);
    $username = 'doc_' . strtolower($n[0][0] . $n[1]) . ($counter++);
    $email = randomEmail($n[0], $n[1], $i+1);
    $pwd = password_hash('password123', PASSWORD_DEFAULT);
    $fecha = date('Y-m-d', strtotime('-' . rand(25,65) . ' years'));
    if ($dry) { echo "[DRY] Docente: $username ($email)\n"; }
    else {
        $insertUserStmt->execute([$username, $pwd, $email, $n[0], $n[1], $fecha, 'M', 1, 1, 0]);
        $uid = $db->lastInsertId();
        $insertDocStmt->execute([$uid, randomDPI()]);
        // agregar direcciones y teléfonos para docente
        $numDirs = rand(0,2);
        for ($d=0;$d<$numDirs;$d++) {
            $tip = ['C','T','O'][array_rand(['C','T','O'])];
            $direccion = ($d==0? 'Casa ' : 'Oficina ') . ($n[1] . ' #' . rand(1,500));
            $insertDireccionStmt->execute([$tip, $direccion, $uid]);
        }
        $numTels = rand(1,2);
        for ($t=0;$t<$numTels;$t++) {
            $tt = ['C','T','O'][array_rand(['C','T','O'])];
            $numero = '5' . strval(rand(10000000,99999999));
            $insertTelefonoStmt->execute([$tt, $numero, $uid]);
        }
        $createdUsers[] = ['id'=>$uid,'role'=>'docente'];
    }
}

echo ($dry?"[DRY]":"") . "Docentes created: $toCreateDoc\n";

// crear encargados
$toCreateEnc = 400;
for ($i=0;$i<$toCreateEnc;$i++) {
    $n = randName($firstNames, $lastNames);
    $username = 'enc_' . strtolower($n[0][0] . $n[1]) . ($counter++);
    $email = randomEmail($n[0], $n[1], $i+1);
    $pwd = password_hash('password123', PASSWORD_DEFAULT);
    $fecha = date('Y-m-d', strtotime('-' . rand(25,80) . ' years'));
    if ($dry) { if ($i<5) echo "[DRY] Encargado: $username ($email)\n"; }
    else {
        $insertUserStmt->execute([$username, $pwd, $email, $n[0], $n[1], $fecha, 'M', 0, 1, 0]);
        $uid = $db->lastInsertId();
        $insertEncStmt->execute([$uid, randomDPI()]);
        $createdUsers[] = ['id'=>$uid,'role'=>'encargado'];
    }
}

echo ($dry?"[DRY]":"") . "Encargados created: $toCreateEnc\n";

// crear estudiantes
$toCreateEst = 500;
for ($i=0;$i<$toCreateEst;$i++) {
    $n = randName($firstNames, $lastNames);
    $username = 'est_' . strtolower($n[0][0] . $n[1]) . ($counter++);
    $email = randomEmail($n[0], $n[1], $i+1);
    $pwd = password_hash('password123', PASSWORD_DEFAULT);
    $fecha = date('Y-m-d', strtotime('-' . rand(5,18) . ' years'));
    $level = $levels[array_rand($levels)];
    $descripcion = "Nivel: $level. Alumno registrado para pruebas.";
    if ($dry) { if ($i<5) echo "[DRY] Estudiante: $username ($email) - $level\n"; }
    else {
        $insertUserStmt->execute([$username, $pwd, $email, $n[0], $n[1], $fecha, 'M', 0, 1, 0]);
        $uid = $db->lastInsertId();
        $insertEstStmt->execute([$uid, null, null, null, null, $descripcion]);
        $createdUsers[] = ['id'=>$uid,'role'=>'estudiante'];
    }
}

echo ($dry?"[DRY]":"") . "Estudiantes created: $toCreateEst\n";

// Relacionar encargados con estudiantes al azar: cada encargado tendrá entre 0 y 4 estudiantes
if ($dry) { echo "[DRY] Simulating assignments...\n"; }
else {
    echo "Assigning students to encargados...\n";
    // obtener todos los ids de encargados y estudiantes actuales
    $encRows = $db->query('SELECT user_ptr_id FROM encargado')->fetchAll();
    $estRows = $db->query('SELECT user_ptr_id FROM estudiante')->fetchAll();
    $estIds = array_map(function($r){ return $r['user_ptr_id']; }, $estRows);
    foreach ($encRows as $er) {
        $encId = $er['user_ptr_id'];
        $count = rand(0,4);
        if ($count === 0) continue;
        $picked = [];
        for ($k=0;$k<$count;$k++) {
            $e = $estIds[array_rand($estIds)];
            if (in_array($e, $picked)) continue; // evitar duplicados para este encargado
            $picked[] = $e;
            $insertEstEncStmt->execute([$e, $encId]);
        }
    }
    echo "Assignments complete.\n";
}

echo "Seeding finished. Use --dry-run to preview or --truncate to reset some tables before seeding.\n";

?>
