<?php
class DashboardController extends Controller {
    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: /auth/login");
            exit;
        }
    }

    public function index() {
        $username = $_SESSION['username'];
        require __DIR__ . '/../views/dashboard/index.php';
    }

    // Muestra la lista de usuarios agrupados por rol/grupo
    public function users() {
        $userModel = $this->loadModel('AuthUser');

        // Agrupar explícitamente por rol: Administradores, Docentes, Encargados, Estudiantes
        $grouped = [
            'Administradores' => ['name' => 'Administradores', 'users' => []],
            'Docentes' => ['name' => 'Docentes', 'users' => []],
            'Encargados' => ['name' => 'Encargados', 'users' => []],
            'Estudiantes' => ['name' => 'Estudiantes', 'users' => []],
            'Sin grupo' => ['name' => 'Sin grupo', 'users' => []]
        ];

        // Obtener todos los usuarios
        $allUsers = $userModel->getAll();
        $adminModel = $this->loadModel('Administrador');
        $docModel = $this->loadModel('Docente');
        $encModel = $this->loadModel('Encargado');
        $estModel = $this->loadModel('Estudiante');
        foreach ($allUsers as $u) {
            $isAdmin = $adminModel->existsForUser($u['id']);
            $isDocente = $docModel->existsForUser($u['id']);
            $isEncargado = $encModel->existsForUser($u['id']);
            $isEstudiante = $estModel->existsForUser($u['id']);

            // Use centralized avatar from auth_user
            $u['avatar'] = $userModel->getAvatarPath($u['id']);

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

        require __DIR__ . '/../views/dashboard/users_list.php';
    }

    // Endpoint AJAX para obtener usuarios paginados por rol
    public function usersAjax() {
        header('Content-Type: application/json');
        $role = $_GET['role'] ?? 'Administradores';
        $q = $_GET['q'] ?? '';
        $page = max(1, (int)($_GET['page'] ?? 1));
        $per = max(10, min(200, (int)($_GET['per_page'] ?? 50)));
        $offset = ($page - 1) * $per;

        $userModel = $this->loadModel('AuthUser');
        $total = $userModel->countUsersByRole($role, $q);
        $rows = $userModel->getUsersByRole($role, $q, $offset, $per);

        // Enriquecer con avatar pequeño usando AuthUser helper
        foreach ($rows as &$r) {
            $r['avatar'] = $userModel->getAvatarPath($r['id']);
        }

        echo json_encode(['total' => $total, 'page' => $page, 'per_page' => $per, 'items' => $rows]);
        exit;
    }

    // Editar colaborador (mostrar formulario y procesar actualización)
    public function editUser() {
        $userModel = $this->loadModel('AuthUser');
        $adminModel = $this->loadModel('Administrador');
        $docModel = $this->loadModel('Docente');
        $encModel = $this->loadModel('Encargado');
        $estModel = $this->loadModel('Estudiante');

        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: /dashboard/users');
            exit;
        }

        $user = $userModel->getById($id);
        if (!$user) {
            header('Location: /dashboard/users');
            exit;
        }

        // Determinar roles
        $roles = [
            'is_admin' => $adminModel->existsForUser($id),
            'is_docente' => $docModel->existsForUser($id),
            'is_encargado' => $encModel->existsForUser($id),
            'is_estudiante' => $estModel->existsForUser($id)
        ];

        // Cargar direcciones y teléfonos existentes
        $direcciones = $userModel->getDirecciones($id);
        $telefonos = $userModel->getTelefonos($id);

        // Para encargados: cargar listado de todos los estudiantes y los asignados actualmente
        $estudianteEncModel = $this->loadModel('EstudianteEncargado');
        $allStudents = $estModel->getAll(); // devuelve todos los auth_user, filtraremos por estudiantes
        // Filtrar solo usuarios que son estudiantes
        $students = [];
        foreach ($allStudents as $s) {
            if ($estModel->existsForUser($s['id'])) {
                $students[] = $s;
            }
        }
        $assignedStudentRows = $estudianteEncModel->getEstudiantes($id); // devuelve rows con estudiante_id
        $assignedStudentIds = array_map(function($r){ return $r['estudiante_id']; }, $assignedStudentRows);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Actualizar campos básicos
            $userModel->updateUser($id, [
                'email' => $_POST['email'] ?? null,
                'first_name' => $_POST['first_name'] ?? null,
                'last_name' => $_POST['last_name'] ?? null,
                'fecha_nacimiento' => $_POST['fecha_nacimiento'] ?? null,
                'genero' => $_POST['genero'] ?? null,
                'is_staff' => isset($_POST['is_staff']) ? 1 : 0,
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
                'is_superuser' => isset($_POST['is_superuser']) ? 1 : 0
            ]);

            // Actualizar DPI si corresponde
            if (isset($_POST['dpi'])) {
                if ($roles['is_admin']) $adminModel->updateForUser($id, $_POST['dpi']);
                if ($roles['is_docente']) $docModel->updateForUser($id, $_POST['dpi']);
                if ($roles['is_encargado']) $encModel->updateForUser($id, $_POST['dpi']);
            }

            // Si es encargado, procesar asignación de estudiantes (campo students[] en POST)
            if ($roles['is_encargado']) {
                $selected = $_POST['students'] ?? [];
                // asegurarse que es array de ids
                if (!is_array($selected)) $selected = [$selected];
                // Reemplazar asignaciones
                $estudianteEncModel->replaceEstudiantesForEncargado($id, $selected);
            }

            // Actualizar estudiante
            if ($roles['is_estudiante']) {
                $descripcion = $_POST['descripcion'] ?? '';
                // manejar foto si se sube
                if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] === UPLOAD_ERR_OK) {
                    $ext = strtolower(pathinfo($_FILES['foto_perfil']['name'], PATHINFO_EXTENSION));
                    $nombreArchivo = uniqid('perfil_') . '.' . $ext;
                    $rutaDestino = __DIR__ . '/../../uploads/perfiles/' . $nombreArchivo;
                    if (move_uploaded_file($_FILES['foto_perfil']['tmp_name'], $rutaDestino)) {
                        // generar versiones small/medium/large
                        $sizes = [ 'small' => 64, 'medium' => 128, 'large' => 256 ];
                        $thumbNames = [];
                        foreach ($sizes as $key => $size) {
                            $img = null;
                            if (in_array($ext, ['jpg','jpeg'])) $img = imagecreatefromjpeg($rutaDestino);
                            if ($ext === 'png') $img = imagecreatefrompng($rutaDestino);
                            if ($ext === 'gif') $img = imagecreatefromgif($rutaDestino);
                            if ($img) {
                                $thumb = imagecreatetruecolor($size,$size);
                                $width = imagesx($img); $height = imagesy($img);
                                imagecopyresampled($thumb, $img, 0,0,0,0,$size,$size,$width,$height);
                                $tn = uniqid('perfil_'.$key.'_') . '.' . $ext;
                                $rutaThumb = __DIR__ . '/../../uploads/perfiles/' . $tn;
                                if (in_array($ext, ['jpg','jpeg'])) imagejpeg($thumb, $rutaThumb);
                                if ($ext === 'png') imagepng($thumb, $rutaThumb);
                                if ($ext === 'gif') imagegif($thumb, $rutaThumb);
                                imagedestroy($thumb);
                                imagedestroy($img);
                                $thumbNames[$key] = $tn;
                            }
                        }
                        // Update estudiante description and auth_user avatar
                        $estModel->updateForUser($id, ['descripcion' => $descripcion]);
                        $userModel->updateAvatarForUser($id, array_merge(['avatar' => $nombreArchivo], $thumbNames));
                    }
                } else {
                    $estModel->updateForUser($id, ['descripcion' => $descripcion]);
                }
            }

            // Actualizar direcciones y teléfonos (reemplaza todas)
            $userModel->updateDirecciones($id, $_POST);
            $userModel->updateTelefonos($id, $_POST);

            header('Location: /dashboard/users');
            exit;
        }

        require __DIR__ . '/../views/dashboard/edit_user.php';
    }

    // Mostrar formulario para asignar una tarjeta (UID) a un usuario
    public function assignCardForm($userId = null)
    {
        // require admin
        $adminModel = $this->loadModel('Administrador');
        $currentUserId = $_SESSION['user_id'];
        if (!$adminModel->existsForUser($currentUserId)) {
            header('HTTP/1.0 403 Forbidden'); echo 'Forbidden'; exit;
        }

        $userModel = $this->loadModel('AuthUser');
        $user = null;
        if ($userId) $user = $userModel->getById($userId);
        require __DIR__ . '/../views/dashboard/assign_card.php';
    }

    // Procesar asignación (POST)
    public function assignCard()
    {
        // require admin
        $adminModel = $this->loadModel('Administrador');
        $currentUserId = $_SESSION['user_id'];
        if (!$adminModel->existsForUser($currentUserId)) {
            header('HTTP/1.0 403 Forbidden'); echo json_encode(['error' => 'forbidden']); exit;
        }

        $uid = $_POST['uid'] ?? null;
        $userId = $_POST['user_ptr_id'] ?? null;
        $force = isset($_POST['force']) && $_POST['force'] == '1';
        $note = $_POST['note'] ?? null;
        header('Content-Type: application/json');
        if (!$uid || !$userId) {
            echo json_encode(['error' => 'missing_params']); return;
        }

        $cardModel = $this->loadModel('Card');
        $assigned = $cardModel->assignToUser($uid, $userId, $note, $force);
        if (!$assigned) {
            $existing = $cardModel->findByUid($uid);
            echo json_encode(['error' => 'already_assigned', 'assigned_to' => $existing ? $existing['user_ptr_id'] : null]);
            return;
        }

        // Audit log in attendance_log
        $logModel = $this->loadModel('AttendanceLog');
        $logModel->record($uid, $userId, 'dashboard.assign', json_encode(['by' => $currentUserId, 'note' => $note]));

        echo json_encode(['ok' => true]);
    }

    // AJAX: search users for autocomplete
    public function searchUserAjax()
    {
        header('Content-Type: application/json');
        $q = $_GET['q'] ?? '';
        $userModel = $this->loadModel('AuthUser');
        $rows = $userModel->searchByName($q, 20);
        echo json_encode($rows);
    }

    // AJAX: get last scans
    public function lastScansAjax()
    {
        header('Content-Type: application/json');
        $log = $this->loadModel('AttendanceLog');
        $rows = $log->getRecent(20);
        echo json_encode($rows);
    }
}
?>