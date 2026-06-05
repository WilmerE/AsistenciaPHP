<?php
// Modelo base para la tabla auth_user
class AuthUser extends Model {
    protected $table = 'auth_user';
    // Métodos comunes para todos los usuarios
    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    public function findByUsername($username) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE username=?");
        $stmt->execute([$username]);
        return $stmt->fetch();
    }
    // Registra un nuevo usuario y lo asocia a un grupo y permisos
    public function register($data) {
        $sql = "INSERT INTO {$this->table} (username, password, email, first_name, last_name, fecha_nacimiento, genero, is_staff, is_active, is_superuser) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $hash = password_hash($data['password'], PASSWORD_DEFAULT);
        $stmt->execute([
            $data['username'],
            $hash,
            $data['email'] ?? null,
            $data['first_name'] ?? null,
            $data['last_name'] ?? null,
            $data['fecha_nacimiento'] ?? null,
            $data['genero'] ?? null,
            !empty($data['is_staff']) ? 1 : 0,
            isset($data['is_active']) ? 1 : 0,
            !empty($data['is_superuser']) ? 1 : 0
        ]);
        $userId = $this->db->lastInsertId();
        // Asigna grupo si se seleccionó
        if (!empty($data['group_id'])) {
            $this->assignGroup($userId, $data['group_id']);
        }
        // Asigna permisos individuales si se seleccionaron
        if (!empty($data['permissions']) && is_array($data['permissions'])) {
            foreach ($data['permissions'] as $permId) {
                $this->assignPermission($userId, $permId);
            }
        }
        // Inserta direcciones si se recibieron y son válidas
        if (!empty($data['tipo_direccion']) && !empty($data['direccion']) && is_array($data['direccion'])) {
            foreach ($data['direccion'] as $i => $dir) {
                $tipo = $data['tipo_direccion'][$i] ?? null;
                // Depuración: log de valores
                error_log('Intentando insertar direccion: tipo=' . var_export($tipo, true) . ', direccion=' . var_export($dir, true));
                // Validar: tipo debe ser C, T u O y dirección no puede ser nula ni vacía
                if (in_array($tipo, ['C','T','O']) && !is_null($dir) && trim($dir) !== '') {
                    $stmt = $this->db->prepare("INSERT INTO direccion (tipo_direccion, direccion, user_id) VALUES (?, ?, ?)");
                    $stmt->execute([$tipo, $dir, $userId]);
                }
            }
        }
        // Inserta teléfonos si se recibieron y son válidos
        if (!empty($data['tipo_telefono']) && !empty($data['telefono']) && is_array($data['telefono'])) {
            foreach ($data['telefono'] as $i => $tel) {
                $tipo = $data['tipo_telefono'][$i] ?? null;
                if (in_array($tipo, ['C','T','O']) && !is_null($tel) && trim($tel) !== '') {
                    $stmt = $this->db->prepare("INSERT INTO telefono (tipo_telefono, numero, user_id) VALUES (?, ?, ?)");
                    $stmt->execute([$tipo, $tel, $userId]);
                }
            }
        }
        return $userId;
    }
    // Asigna un grupo a un usuario
    public function assignGroup($userId, $groupId) {
        $sql = "INSERT INTO auth_user_groups (user_id, group_id) VALUES (?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId, $groupId]);
    }

    // Asigna un permiso individual a un usuario
    public function assignPermission($userId, $permId) {
        $sql = "INSERT INTO auth_user_user_permissions (user_id, permission_id) VALUES (?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId, $permId]);
    }
    // Login de usuario (verifica contraseña y actualiza último login)
    public function login($username, $password) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE username=? AND is_active=1 LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            $this->db->prepare("UPDATE {$this->table} SET last_login=NOW() WHERE id=?")
                     ->execute([$user['id']]);
            return $user;
        }
        return false;
    }
    // Obtiene todos los grupos disponibles
    public function getAllGroups() {
        $stmt = $this->db->query("SELECT * FROM auth_group ORDER BY name");
        return $stmt->fetchAll();
    }

    // Obtiene todos los permisos disponibles
    public function getAllPermissions() {
        $stmt = $this->db->query("SELECT * FROM auth_permission ORDER BY name");
        return $stmt->fetchAll();
    }
    // Devuelve la instancia de base de datos (PDO)
    public function getDb() {
        return $this->db;
    }
    // Consulta por ID
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    // Consulta todos los usuarios
    public function getAll() {
        return $this->db->query("SELECT * FROM {$this->table}")->fetchAll();
    }

    // Search users by name, username or email (simple autocomplete)
    public function searchByName($q, $limit = 10) {
        $q = trim($q);
        if ($q === '') return [];
        $like = '%' . $q . '%';
        $sql = "SELECT id, username, first_name, last_name, email FROM {$this->table} WHERE CONCAT(first_name, ' ', last_name, ' ', username, ' ', email) LIKE ? LIMIT " . (int)$limit;
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$like]);
        return $stmt->fetchAll();
    }
    // Agregar dirección
    public function addDireccion($userId, $tipo, $direccion) {
        $stmt = $this->db->prepare("INSERT INTO direccion (tipo_direccion, direccion, user_id) VALUES (?, ?, ?)");
        $stmt->execute([$tipo, $direccion, $userId]);
    }
    // Agregar teléfono
    public function addTelefono($userId, $tipo, $numero) {
        $stmt = $this->db->prepare("INSERT INTO telefono (tipo_telefono, numero, user_id) VALUES (?, ?, ?)");
        $stmt->execute([$tipo, $numero, $userId]);
    }
    // Obtener direcciones
    public function getDirecciones($userId) {
        $stmt = $this->db->prepare("SELECT * FROM direccion WHERE user_id=?");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
    // Obtener teléfonos
    public function getTelefonos($userId) {
        $stmt = $this->db->prepare("SELECT * FROM telefono WHERE user_id=?");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
    // Obtener grupo del usuario
    public function getUserGroup($userId) {
        $stmt = $this->db->prepare("SELECT group_id FROM auth_user_groups WHERE user_id=?");
        $stmt->execute([$userId]);
        $row = $stmt->fetch();
        return $row ? $row['group_id'] : null;
    }
    // Obtener permisos individuales del usuario
    public function getUserPermissions($userId) {
        $stmt = $this->db->prepare("SELECT permission_id FROM auth_user_user_permissions WHERE user_id=?");
        $stmt->execute([$userId]);
        return array_column($stmt->fetchAll(), 'permission_id');
    }
    // Actualizar datos básicos del usuario
    public function updateUser($userId, $data) {
        $sql = "UPDATE {$this->table} SET email=?, first_name=?, last_name=?, fecha_nacimiento=?, genero=?, is_staff=?, is_active=?, is_superuser=? WHERE id=?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $data['email'] ?? null,
            $data['first_name'] ?? null,
            $data['last_name'] ?? null,
            $data['fecha_nacimiento'] ?? null,
            $data['genero'] ?? null,
            !empty($data['is_staff']) ? 1 : 0,
            isset($data['is_active']) ? 1 : 0,
            !empty($data['is_superuser']) ? 1 : 0,
            $userId
        ]);
    }
    // Actualizar direcciones (elimina y vuelve a insertar)
    public function updateDirecciones($userId, $data) {
        $this->db->prepare("DELETE FROM direccion WHERE user_id=?")->execute([$userId]);
        if (!empty($data['tipo_direccion']) && !empty($data['direccion']) && is_array($data['direccion'])) {
            foreach ($data['direccion'] as $i => $dir) {
                $tipo = $data['tipo_direccion'][$i] ?? null;
                if ($dir && $tipo) {
                    $stmt = $this->db->prepare("INSERT INTO direccion (tipo_direccion, direccion, user_id) VALUES (?, ?, ?)");
                    $stmt->execute([$tipo, $dir, $userId]);
                }
            }
        }
    }
    // Actualizar teléfonos (elimina y vuelve a insertar)
    public function updateTelefonos($userId, $data) {
        $this->db->prepare("DELETE FROM telefono WHERE user_id=?")->execute([$userId]);
        if (!empty($data['tipo_telefono']) && !empty($data['telefono']) && is_array($data['telefono'])) {
            foreach ($data['telefono'] as $i => $tel) {
                $tipo = $data['tipo_telefono'][$i] ?? null;
                if ($tel && $tipo) {
                    $stmt = $this->db->prepare("INSERT INTO telefono (tipo_telefono, numero, user_id) VALUES (?, ?, ?)");
                    $stmt->execute([$tipo, $tel, $userId]);
                }
            }
        }
    }
    // Actualizar grupo (elimina y vuelve a insertar)
    public function updateUserGroup($userId, $groupId) {
        $this->db->prepare("DELETE FROM auth_user_groups WHERE user_id=?")->execute([$userId]);
        if ($groupId) {
            $stmt = $this->db->prepare("INSERT INTO auth_user_groups (user_id, group_id) VALUES (?, ?)");
            $stmt->execute([$userId, $groupId]);
        }
    }
    // Actualizar permisos individuales (elimina y vuelve a insertar)
    public function updateUserPermissions($userId, $permissions) {
        $this->db->prepare("DELETE FROM auth_user_user_permissions WHERE user_id=?")->execute([$userId]);
        if (!empty($permissions) && is_array($permissions)) {
            foreach ($permissions as $permId) {
                $stmt = $this->db->prepare("INSERT INTO auth_user_user_permissions (user_id, permission_id) VALUES (?, ?)");
                $stmt->execute([$userId, $permId]);
            }
        }
    }
    // Actualizar flags avanzados
    public function updateFlags($userId, $data) {
        // Ya se actualizan en updateUser, este método es placeholder si se requiere lógica extra
    }
    // ...otros métodos comunes...

    // Avatar helpers: get and update avatar stored on auth_user
    public function getAvatarPath($userId) {
        $stmt = $this->db->prepare("SELECT avatar_small, avatar FROM {$this->table} WHERE id=? LIMIT 1");
        $stmt->execute([$userId]);
        $r = $stmt->fetch();
        if ($r) {
            if (!empty($r['avatar_small'])) return '/uploads/perfiles/' . $r['avatar_small'];
            if (!empty($r['avatar'])) return '/uploads/perfiles/' . $r['avatar'];
        }
        return '/uploads/perfiles/no_profile.jpg';
    }

    public function updateAvatarForUser($userId, $data) {
        $fields = [];
        $params = [];
        if (isset($data['avatar'])) { $fields[] = 'avatar = ?'; $params[] = $data['avatar']; }
        if (isset($data['avatar_small'])) { $fields[] = 'avatar_small = ?'; $params[] = $data['avatar_small']; }
        if (isset($data['avatar_medium'])) { $fields[] = 'avatar_medium = ?'; $params[] = $data['avatar_medium']; }
        if (isset($data['avatar_large'])) { $fields[] = 'avatar_large = ?'; $params[] = $data['avatar_large']; }
        if (count($fields) === 0) return;
        $params[] = $userId;
        $sql = 'UPDATE ' . $this->table . ' SET ' . implode(', ', $fields) . ' WHERE id = ?';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
    }

    // Obtiene usuarios por rol con búsqueda y paginado
    // $roleKey expected: 'Administradores','Docentes','Encargados','Estudiantes','Sin grupo'
    public function getUsersByRole($roleKey, $q = '', $offset = 0, $limit = 50) {
        $params = [];
        $like = '';
        if ($q !== '') {
            // usar COLLATE para ignore accents/case if supported by the DB charset
            $like = " AND (CONCAT(au.first_name, ' ', au.last_name, ' ', au.username, ' ', au.email) COLLATE utf8mb4_general_ci LIKE ? )";
            $params[] = '%' . $q . '%';
        }
        // asegurar enteros
        $offset = max(0, (int)$offset);
        $limit = max(1, (int)$limit);
        switch ($roleKey) {
            case 'Administradores':
                $sql = "SELECT au.* FROM auth_user au JOIN administrador a ON a.user_ptr_id = au.id WHERE 1=1 " . $like . " ORDER BY au.first_name, au.last_name";
                break;
            case 'Docentes':
                $sql = "SELECT au.* FROM auth_user au JOIN docente d ON d.user_ptr_id = au.id WHERE 1=1 " . $like . " ORDER BY au.first_name, au.last_name";
                break;
            case 'Encargados':
                $sql = "SELECT au.* FROM auth_user au JOIN encargado e ON e.user_ptr_id = au.id WHERE 1=1 " . $like . " ORDER BY au.first_name, au.last_name";
                break;
            case 'Estudiantes':
                $sql = "SELECT au.* FROM auth_user au JOIN estudiante s ON s.user_ptr_id = au.id WHERE 1=1 " . $like . " ORDER BY au.first_name, au.last_name";
                break;
            case 'Sin grupo':
            default:
                // Usuarios que no pertenecen a ninguna tabla de rol
                $sql = "SELECT au.* FROM auth_user au LEFT JOIN administrador a ON a.user_ptr_id = au.id LEFT JOIN docente d ON d.user_ptr_id = au.id LEFT JOIN encargado e ON e.user_ptr_id = au.id LEFT JOIN estudiante s ON s.user_ptr_id = au.id WHERE a.user_ptr_id IS NULL AND d.user_ptr_id IS NULL AND e.user_ptr_id IS NULL AND s.user_ptr_id IS NULL " . $like . " ORDER BY au.first_name, au.last_name";
                break;
        }
        // agregar LIMIT directamente (evita problemas con parámetros ligados en LIMIT)
        $sql .= " LIMIT " . $offset . ", " . $limit;
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function countUsersByRole($roleKey, $q = '') {
        $params = [];
        $like = '';
        if ($q !== '') {
            $like = " AND (CONCAT(au.first_name, ' ', au.last_name, ' ', au.username, ' ', au.email) COLLATE utf8mb4_general_ci LIKE ? )";
            $params[] = '%' . $q . '%';
        }
        switch ($roleKey) {
            case 'Administradores':
                $sql = "SELECT COUNT(*) FROM auth_user au JOIN administrador a ON a.user_ptr_id = au.id WHERE 1=1 " . $like;
                break;
            case 'Docentes':
                $sql = "SELECT COUNT(*) FROM auth_user au JOIN docente d ON d.user_ptr_id = au.id WHERE 1=1 " . $like;
                break;
            case 'Encargados':
                $sql = "SELECT COUNT(*) FROM auth_user au JOIN encargado e ON e.user_ptr_id = au.id WHERE 1=1 " . $like;
                break;
            case 'Estudiantes':
                $sql = "SELECT COUNT(*) FROM auth_user au JOIN estudiante s ON s.user_ptr_id = au.id WHERE 1=1 " . $like;
                break;
            case 'Sin grupo':
            default:
                $sql = "SELECT COUNT(*) FROM auth_user au LEFT JOIN administrador a ON a.user_ptr_id = au.id LEFT JOIN docente d ON d.user_ptr_id = au.id LEFT JOIN encargado e ON e.user_ptr_id = au.id LEFT JOIN estudiante s ON s.user_ptr_id = au.id WHERE a.user_ptr_id IS NULL AND d.user_ptr_id IS NULL AND e.user_ptr_id IS NULL AND s.user_ptr_id IS NULL " . $like;
                break;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }
}
