<?php
// Modelo para docente, hereda de AuthUser
class Docente extends AuthUser {
    protected $table = 'auth_user';
    // Métodos y atributos propios de docente
    // ...agrega aquí los métodos específicos...

    public function register($data) {
        $stmt = $this->db->prepare("INSERT INTO docente (user_ptr_id, dpi) VALUES (?, ?)");
        $stmt->execute([$data['user_ptr_id'], $data['dpi']]);
    }
}
