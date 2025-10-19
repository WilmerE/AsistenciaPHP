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
    public function existsForUser($userId) {
        $stmt = $this->db->prepare("SELECT 1 FROM docente WHERE user_ptr_id=? LIMIT 1");
        $stmt->execute([$userId]);
        return (bool) $stmt->fetchColumn();
    }
    // Actualiza campos del docente para un usuario
    public function updateForUser($userId, $dpi) {
        $stmt = $this->db->prepare("UPDATE docente SET dpi=? WHERE user_ptr_id=?");
        $stmt->execute([$dpi, $userId]);
    }
    // Obtener DPI del docente por user id
    public function getDpi($userId) {
        $stmt = $this->db->prepare("SELECT dpi FROM docente WHERE user_ptr_id=? LIMIT 1");
        $stmt->execute([$userId]);
        return $stmt->fetchColumn();
    }
}
