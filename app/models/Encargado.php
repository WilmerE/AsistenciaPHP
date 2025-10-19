<?php
// Modelo para encargado, hereda de AuthUser
class Encargado extends AuthUser {
    protected $table = 'auth_user';
    // Métodos y atributos propios de encargado
    // ...agrega aquí los métodos específicos...

    public function register($data) {
        $stmt = $this->db->prepare("INSERT INTO encargado (user_ptr_id, dpi) VALUES (?, ?)");
        $stmt->execute([$data['user_ptr_id'], $data['dpi']]);
    }
    public function existsForUser($userId) {
        $stmt = $this->db->prepare("SELECT 1 FROM encargado WHERE user_ptr_id=? LIMIT 1");
        $stmt->execute([$userId]);
        return (bool) $stmt->fetchColumn();
    }
}
