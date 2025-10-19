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

        require __DIR__ . '/../views/dashboard/users_list.php';
    }
}
?>