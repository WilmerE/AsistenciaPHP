<?php
// Modelo para la gestión de usuarios, roles y permisos
class User extends Model {
    // Tabla principal de usuarios
    protected $table = 'auth_user';

    // Registra un nuevo usuario y lo asocia a un grupo y permisos
    public function register($data) {
        // Inserta el usuario en la tabla auth_user
        $sql = "INSERT INTO {$this->table} (username, password, email, first_name, last_name) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $hash = password_hash($data['password'], PASSWORD_DEFAULT);
        $stmt->execute([
            $data['username'],
            $hash,
            $data['email'],
            $data['first_name'],
            $data['last_name']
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
        return $userId;
    }

    // Busca usuario por nombre
    public function findByUsername($username) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE username=? AND is_active=1 LIMIT 1");
        $stmt->execute([$username]);
        return $stmt->fetch();
    }

    // Login de usuario (verifica contraseña y actualiza último login)
    public function login($username, $password) {
        $user = $this->findByUsername($username);
        if ($user && password_verify($password, $user['password'])) {
            $this->db->prepare("UPDATE {$this->table} SET last_login=NOW() WHERE id=?")
                     ->execute([$user['id']]);
            return $user;
        }
        return false;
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
}
?>