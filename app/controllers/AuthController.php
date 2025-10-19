<?php
// Controlador encargado de la autenticación de usuarios (login, registro, logout)
class AuthController extends Controller {
    // Modelo de usuario para operaciones de base de datos
    private $userModel;

    // Constructor: carga el modelo AuthUser (base)
    public function __construct() {
        $this->userModel = $this->loadModel('AuthUser');
    }

    // Muestra el formulario de login y procesa el inicio de sesión
    public function login() {
        // Si el formulario fue enviado por POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];

            // Verifica las credenciales con el modelo
            $user = $this->userModel->login($username, $password);
            if ($user) {
                // Si el login es correcto, guarda datos en sesión y redirige al dashboard
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['first_name'] = $user['first_name'];
                $_SESSION['last_name'] = $user['last_name'];
                $_SESSION['full_name'] = $user['first_name'] . ' ' . $user['last_name'];
                header("Location: /dashboard/index");
                exit;
            } else {
                // Si falla, muestra mensaje de error
                $error = "Usuario o contraseña incorrectos";
                require __DIR__ . '/../views/auth/login.php';
            }
        } else {
            // Si es GET, solo muestra el formulario
            require __DIR__ . '/../views/auth/login.php';
        }
    }


    // Cierra la sesión del usuario y redirige al login
    public function logout() {
        session_destroy();
        header("Location: /auth/login");
        exit;
    }

    // Muestra el formulario para crear un grupo/rol y asignar permisos en el mismo paso
    public function groupCreate() {
        // Obtener todos los permisos para mostrar en el formulario
        $permissions = $this->userModel->getAllPermissions();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name']);
            if ($name === '') {
                $error = "El nombre del grupo no puede estar vacío.";
                require __DIR__ . '/../views/auth/group_create.php';
                return;
            }
            // Verifica si el grupo ya existe
            $stmt = $this->userModel->getDb()->prepare("SELECT id FROM auth_group WHERE name = ?");
            $stmt->execute([$name]);
            if ($stmt->fetch()) {
                $error = "El grupo ya existe.";
                require __DIR__ . '/../views/auth/group_create.php';
                return;
            }
            // Inserta el grupo
            $stmt = $this->userModel->getDb()->prepare("INSERT INTO auth_group (name) VALUES (?)");
            $stmt->execute([$name]);
            $groupId = $this->userModel->getDb()->lastInsertId();
            // Asigna los permisos seleccionados al grupo
            if (!empty($_POST['permissions']) && is_array($_POST['permissions'])) {
                foreach ($_POST['permissions'] as $permId) {
                    $stmt = $this->userModel->getDb()->prepare("INSERT INTO auth_group_permissions (group_id, permission_id) VALUES (?, ?)");
                    $stmt->execute([$groupId, $permId]);
                }
            }
            header("Location: /auth/register");
            exit;
        } else {
            require __DIR__ . '/../views/auth/group_create.php';
        }
    }

    // Muestra el formulario para asignar permisos a un grupo/rol y guarda los cambios
    public function groupPermissions() {
        // Obtener todos los grupos y permisos
        $groups = $this->userModel->getAllGroups();
        $permissions = $this->userModel->getAllPermissions();
        $group_permissions = [];
        $selected_group = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $selected_group = $_POST['group_id'];
            if (!$selected_group) {
                $error = "Debes seleccionar un grupo.";
                require __DIR__ . '/../views/auth/group_permissions.php';
                return;
            }
            // Elimina permisos actuales del grupo
            $stmt = $this->userModel->getDb()->prepare("DELETE FROM auth_group_permissions WHERE group_id = ?");
            $stmt->execute([$selected_group]);
            // Asigna los nuevos permisos seleccionados
            if (!empty($_POST['permissions']) && is_array($_POST['permissions'])) {
                foreach ($_POST['permissions'] as $permId) {
                    $stmt = $this->userModel->getDb()->prepare("INSERT INTO auth_group_permissions (group_id, permission_id) VALUES (?, ?)");
                    $stmt->execute([$selected_group, $permId]);
                }
                $group_permissions = $_POST['permissions'];
            } else {
                $group_permissions = [];
            }
            $msg = "Permisos actualizados correctamente.";
            require __DIR__ . '/../views/auth/group_permissions.php';
            return;
        } elseif (isset($_GET['group_id'])) {
            // Si se seleccionó un grupo por GET, cargar sus permisos actuales
            $selected_group = $_GET['group_id'];
            $stmt = $this->userModel->getDb()->prepare("SELECT permission_id FROM auth_group_permissions WHERE group_id = ?");
            $stmt->execute([$selected_group]);
            $group_permissions = array_column($stmt->fetchAll(), 'permission_id');
        }
        require __DIR__ . '/../views/auth/group_permissions.php';
    }

    // Registro centralizado de usuarios de cualquier tipo
    public function registerUser() {
        $error = null;
        $groups = $this->userModel->getAllGroups();
        $permissions = $this->userModel->getAllPermissions();
        $direcciones = [];
        $telefonos = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // DEBUG: log POST and FILES for UI test troubleshooting
            $logDir = __DIR__ . '/../../app/logs';
            if (!is_dir($logDir)) @mkdir($logDir, 0755, true);
            $logFile = $logDir . '/register_debug.log';
            $filesSummary = [];
            foreach ($_FILES as $k => $f) {
                $filesSummary[$k] = ['name'=>($f['name'] ?? null),'error'=>($f['error'] ?? null),'size'=>($f['size'] ?? null),'tmp_name'=>($f['tmp_name'] ?? null)];
            }
            @file_put_contents($logFile, "--- register POST at " . date('c') . " ---\n" . var_export(['_POST'=>$_POST, '_FILES'=>$filesSummary], true) . "\n", FILE_APPEND);
            // Validación básica
            if ($_POST['password'] !== $_POST['password_confirm']) {
                $error = "Las contraseñas no coinciden";
                require __DIR__ . '/../views/auth/register_user.php';
                return;
            }
            $tipo = $_POST['tipo_usuario'];
            // Crear usuario base y asociar direcciones/teléfonos
            $userModel = $this->loadModel('AuthUser');
            try {
                $userId = $userModel->register($_POST);
            } catch (Exception $e) {
                @file_put_contents('/tmp/register_debug.log', "Exception during register: " . $e->getMessage() . "\n", FILE_APPEND);
                // Re-throw for visibility in logs
                throw $e;
            }
            // Según tipo, crear registro extra y relacionar con la tabla correspondiente
            if ($tipo === 'administrador') {
                $admModel = $this->loadModel('Administrador');
                $admModel->register(['user_ptr_id' => $userId, 'dpi' => $_POST['dpi']]);
            } elseif ($tipo === 'docente') {
                $docModel = $this->loadModel('Docente');
                $docModel->register(['user_ptr_id' => $userId, 'dpi' => $_POST['dpi']]);
            } elseif ($tipo === 'encargado') {
                $encModel = $this->loadModel('Encargado');
                $encModel->register(['user_ptr_id' => $userId, 'dpi' => $_POST['dpi']]);
            } elseif ($tipo === 'estudiante') {
                // Manejo de foto de perfil: generar versiones y guardarlas en auth_user
                $foto = null;
                $foto_small = null;
                $foto_medium = null;
                $foto_large = null;
                if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] === UPLOAD_ERR_OK) {
                    $ext = strtolower(pathinfo($_FILES['foto_perfil']['name'], PATHINFO_EXTENSION));
                    $nombreArchivo = uniqid('perfil_') . '.' . $ext;
                    $rutaDestino = __DIR__ . '/../../uploads/perfiles/' . $nombreArchivo;
                    if (move_uploaded_file($_FILES['foto_perfil']['tmp_name'], $rutaDestino)) {
                        $foto = $nombreArchivo;
                        // Crear versiones redimensionadas
                        $sizes = [
                            'small' => 64,
                            'medium' => 128,
                            'large' => 256
                        ];
                        foreach ($sizes as $key => $size) {
                            $img = null;
                            if ($ext === 'jpg' || $ext === 'jpeg') {
                                $img = imagecreatefromjpeg($rutaDestino);
                            } elseif ($ext === 'png') {
                                $img = imagecreatefrompng($rutaDestino);
                            } elseif ($ext === 'gif') {
                                $img = imagecreatefromgif($rutaDestino);
                            }
                            if ($img) {
                                $width = imagesx($img);
                                $height = imagesy($img);
                                $thumb = imagecreatetruecolor($size, $size);
                                imagecopyresampled($thumb, $img, 0, 0, 0, 0, $size, $size, $width, $height);
                                $nombreThumb = uniqid('perfil_' . $key . '_') . '.' . $ext;
                                $rutaThumb = __DIR__ . '/../../uploads/perfiles/' . $nombreThumb;
                                if ($ext === 'jpg' || $ext === 'jpeg') {
                                    imagejpeg($thumb, $rutaThumb);
                                } elseif ($ext === 'png') {
                                    imagepng($thumb, $rutaThumb);
                                } elseif ($ext === 'gif') {
                                    imagegif($thumb, $rutaThumb);
                                }
                                imagedestroy($thumb);
                                if ($key === 'small') $foto_small = $nombreThumb;
                                if ($key === 'medium') $foto_medium = $nombreThumb;
                                if ($key === 'large') $foto_large = $nombreThumb;
                            }
                            if ($img) imagedestroy($img);
                        }
                    }
                }
                $descripcion = $_POST['descripcion'] ?? '';
                // Registrar estudiante (solo descripción y user_ptr)
                $estModel = $this->loadModel('Estudiante');
                $estModel->register([
                    'user_ptr_id' => $userId,
                    'descripcion' => $descripcion
                ]);

                // Actualizar avatar en auth_user (si se subió una foto)
                if ($foto !== null) {
                    $userModel->updateAvatarForUser($userId, [
                        'avatar' => $foto,
                        'avatar_small' => $foto_small,
                        'avatar_medium' => $foto_medium,
                        'avatar_large' => $foto_large,
                    ]);
                }
            }
            header("Location: /auth/login");
            exit;
        } else {
            // Para el registro, pasar grupos y permisos a la vista
            require __DIR__ . '/../views/auth/register_user.php';
        }
    }
}
?>