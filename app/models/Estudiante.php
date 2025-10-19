<?php
// Modelo para estudiante, hereda de AuthUser
class Estudiante extends AuthUser {
    protected $table = 'auth_user';
    // Métodos y atributos propios de estudiante
    // ...agrega aquí los métodos específicos...

    public function register($data) {
        $stmt = $this->db->prepare("INSERT INTO estudiante (user_ptr_id, foto_perfil, foto_perfil_small, foto_perfil_medium, foto_perfil_large, descripcion) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['user_ptr_id'],
            $data['foto_perfil'],
            $data['foto_perfil_small'],
            $data['foto_perfil_medium'],
            $data['foto_perfil_large'],
            $data['descripcion']
        ]);
    }
    
    // Retorna el nombre de archivo de la foto pequeña para un user_id (o null si no existe)
    public function getFotoSmallByUserId($userId) {
        $stmt = $this->db->prepare("SELECT foto_perfil_small FROM estudiante WHERE user_ptr_id = ? LIMIT 1");
        $stmt->execute([$userId]);
        $row = $stmt->fetch();
        if ($row && !empty($row['foto_perfil_small'])) {
            return $row['foto_perfil_small'];
        }
        return null;
    }
    // Comprueba si existe registro de estudiante para el user id
    public function existsForUser($userId) {
        $stmt = $this->db->prepare("SELECT 1 FROM estudiante WHERE user_ptr_id=? LIMIT 1");
        $stmt->execute([$userId]);
        return (bool) $stmt->fetchColumn();
    }
    // Devuelve ruta pública al avatar para un usuario
    public function getAvatarPath($userId) {
        $fotoSmall = $this->getFotoSmallByUserId($userId);
        if ($fotoSmall) return '/uploads/perfiles/' . $fotoSmall;
        return '/uploads/perfiles/no_profile.jpg';
    }
    // Actualiza campos del estudiante para un usuario (foto/descripción)
    public function updateForUser($userId, $data) {
        $fields = [];
        $params = [];
        if (isset($data['foto_perfil'])) {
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
