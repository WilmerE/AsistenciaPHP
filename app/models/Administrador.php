<?php
// Modelo para administrador, hereda de AuthUser
require_once __DIR__ . '/AuthUser.php';
class Administrador extends AuthUser {
    protected $table = 'auth_user'; // Hereda la tabla base
    // Métodos y atributos propios de administrador
    public function getDpi($userId) {
        $stmt = $this->db->prepare("SELECT dpi FROM administrador WHERE user_ptr_id=?");
        $stmt->execute([$userId]);
        return $stmt->fetchColumn();
    }
    public function register($data) {
        $stmt = $this->db->prepare("INSERT INTO administrador (user_ptr_id, dpi) VALUES (?, ?)");
        $stmt->execute([$data['user_ptr_id'], $data['dpi']]);
    }
    // Comprueba si existe un registro de administrador para el user id
    public function existsForUser($userId) {
        $stmt = $this->db->prepare("SELECT 1 FROM administrador WHERE user_ptr_id=? LIMIT 1");
        $stmt->execute([$userId]);
        return (bool) $stmt->fetchColumn();
    }
    // Actualiza campos del administrador para un usuario
    public function updateForUser($userId, $dpi) {
        $stmt = $this->db->prepare("UPDATE administrador SET dpi=? WHERE user_ptr_id=?");
        $stmt->execute([$dpi, $userId]);
    }
    // ...otros métodos específicos...
}
