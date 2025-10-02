<?php
// Modelo para colaborador, hereda de AuthUser
class Colaborador extends AuthUser {
    protected $table = 'auth_user';

    // Inserta datos propios de colaborador
    public function saveColaborador($userId, $data) {
        $stmt = $this->db->prepare("INSERT INTO colaborador (user_ptr_id, puesto) VALUES (?, ?)");
        $stmt->execute([$userId, $data['puesto']]);
    }
    // Inserta direcciones
    public function saveDirecciones($userId, $direcciones) {
        $stmt = $this->db->prepare("INSERT INTO colaborador_direccion (colaborador_id, direccion) VALUES (?, ?)");
        foreach ($direcciones as $dir) {
            $stmt->execute([$userId, $dir]);
        }
    }
    // Inserta teléfonos
    public function saveTelefonos($userId, $telefonos) {
        $stmt = $this->db->prepare("INSERT INTO colaborador_telefono (colaborador_id, telefono) VALUES (?, ?)");
        foreach ($telefonos as $tel) {
            $stmt->execute([$userId, $tel]);
        }
    }
}
?>