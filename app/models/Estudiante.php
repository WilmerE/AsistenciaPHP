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
}
