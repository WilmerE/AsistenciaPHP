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
}
