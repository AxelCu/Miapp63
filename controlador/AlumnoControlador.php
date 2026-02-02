<?php
require_once 'dao/AlumnoDao.php';

class AlumnoControlador {

    private $dao;

    public function __construct() {
        $this->dao = new AlumnoDao();
    }

    public function consultar() {
        $alumnos = $this->dao->listarAlumnos();
        require 'vista/alumno/consultar.php';
    }

    public function ver() {
        $alumno = $this->dao->obtenerPorId($_GET['id']);
        require 'vista/alumno/ver.php';
    }

    public function editar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->dao->actualizar($_POST);
            header('Location: index.php?accion=consultarAlumnos');
            exit;
        }
        $alumno = $this->dao->obtenerPorId($_GET['id']);
        require 'vista/alumno/editar.php';
    }

    public function eliminar() {
        $this->dao->eliminar($_GET['id']);
        header('Location: index.php?accion=consultarAlumnos');
        exit;
    }
}
