<?php
// Modelo para la tabla relacional estudiante_encargado
class EstudianteEncargado extends Model {
    protected $table = 'estudiante_encargado';

    // Asocia un encargado a un estudiante
    public function asignarEncargado($estudianteId, $encargadoId) {
        $stmt = $this->db->prepare("INSERT INTO estudiante_encargado (estudiante_id, encargado_id) VALUES (?, ?)");
        $stmt->execute([$estudianteId, $encargadoId]);
    }

    // Obtiene los encargados de un estudiante
    public function getEncargados($estudianteId) {
        $stmt = $this->db->prepare("SELECT encargado_id FROM estudiante_encargado WHERE estudiante_id=?");
        $stmt->execute([$estudianteId]);
        return $stmt->fetchAll();
    }

    // Obtiene los estudiantes de un encargado
    public function getEstudiantes($encargadoId) {
        $stmt = $this->db->prepare("SELECT estudiante_id FROM estudiante_encargado WHERE encargado_id=?");
        $stmt->execute([$encargadoId]);
        return $stmt->fetchAll();
    }
}
