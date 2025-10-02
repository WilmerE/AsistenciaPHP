<?php
// Modelo para estudiante, hereda de AuthUser
class Estudiante extends AuthUser {
    protected $table = 'auth_user';
    // Métodos y atributos propios de estudiante
    // ...agrega aquí los métodos específicos...

    public function register($data) {
        $stmt = $this->db->prepare("INSERT INTO estudiante (user_ptr_id, encargado_id) VALUES (?, 0)");
        $stmt->execute([$data['user_ptr_id']]);
    }
}
