<?php
// Modelo para estudiante, hereda de AuthUser
class Estudiante extends AuthUser {
    protected $table = 'auth_user';
    // Métodos y atributos propios de estudiante
    // ...agrega aquí los métodos específicos...

    public function register($data) {
        $stmt = $this->db->prepare("INSERT INTO estudiante (user_ptr_id, descripcion) VALUES (?, ?)");
        $stmt->execute([
            $data['user_ptr_id'],
            $data['descripcion'] ?? null
        ]);
    }
    
    // Retorna el nombre de archivo de la foto pequeña para un user_id (o null si no existe)
    public function getFotoSmallByUserId($userId) {
        // ahora se usa avatar en auth_user; dejar función para compatibilidad
        $stmt = $this->db->prepare("SELECT avatar_small FROM auth_user WHERE id = ? LIMIT 1");
        $stmt->execute([$userId]);
        $row = $stmt->fetch();
        return ($row && !empty($row['avatar_small'])) ? $row['avatar_small'] : null;
    }
    // Comprueba si existe registro de estudiante para el user id
    public function existsForUser($userId) {
        $stmt = $this->db->prepare("SELECT 1 FROM estudiante WHERE user_ptr_id=? LIMIT 1");
        $stmt->execute([$userId]);
        return (bool) $stmt->fetchColumn();
    }
    // Devuelve ruta pública al avatar para un usuario
    public function getAvatarPath($userId) {
        // Delegate to auth_user helper if available
        $stmt = $this->db->prepare("SELECT avatar_small, avatar FROM auth_user WHERE id=? LIMIT 1");
        $stmt->execute([$userId]);
        $r = $stmt->fetch();
        if ($r) {
            if (!empty($r['avatar_small'])) return '/uploads/perfiles/' . $r['avatar_small'];
            if (!empty($r['avatar'])) return '/uploads/perfiles/' . $r['avatar'];
        }
        return '/uploads/perfiles/no_profile.jpg';
    }
    // Actualiza campos del estudiante para un usuario (foto/descripción)
    public function updateForUser($userId, $data) {
        $fields = [];
        $params = [];
        if (isset($data['foto_perfil'])) {
            // keep compatibility but recommend using AuthUser->updateAvatarForUser
            $fields[] = 'foto_perfil = ?';
            $params[] = $data['foto_perfil'];
        }
        if (isset($data['foto_perfil_small'])) {
            $fields[] = 'foto_perfil_small = ?';
            $params[] = $data['foto_perfil_small'];
        }
        if (isset($data['descripcion'])) {
            $fields[] = 'descripcion = ?';
            $params[] = $data['descripcion'];
        }
        if (count($fields) === 0) return;
        $params[] = $userId;
        $sql = 'UPDATE estudiante SET ' . implode(', ', $fields) . ' WHERE user_ptr_id = ?';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
    }

    // Devuelve la fila de estudiante por user_ptr_id
    public function getByUserId($userId) {
        $stmt = $this->db->prepare("SELECT * FROM estudiante WHERE user_ptr_id = ? LIMIT 1");
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }
}
