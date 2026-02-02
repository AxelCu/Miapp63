<?php
require_once 'bd/Conexion.php';

class AlumnoDao {

    private $conn;

    public function __construct() {
        $conexion = new Conexion();
        $this->conn = $conexion->conectar();
    }

    public function listarAlumnos() {
        $sql = "SELECT * FROM Alumnos";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id) {
        $sql = "SELECT * FROM Alumnos WHERE Id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizar($data) {
        $sql = "UPDATE Alumnos SET
                Cedula = ?, Nombres = ?, Apellidos = ?, Correo = ?, Telefono = ?, FechaNacimiento = ?
                WHERE Id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            $data['Cedula'],
            $data['Nombres'],
            $data['Apellidos'],
            $data['Correo'],
            $data['Telefono'],
            $data['FechaNacimiento'],
            $data['Id']
        ]);
    }

    public function eliminar($id) {
        $sql = "DELETE FROM Alumnos WHERE Id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$id]);
    }
}
