<?php require_once 'vista/layout/header.php'; ?>

<div class="container mt-4">
    <h3>Editar Alumno</h3>

    <form method="POST">
        <input type="hidden" name="Id" value="<?= $alumno['Id'] ?>">

        <input class="form-control mb-2" name="Cedula" value="<?= $alumno['Cedula'] ?>">
        <input class="form-control mb-2" name="Nombres" value="<?= $alumno['Nombres'] ?>">
        <input class="form-control mb-2" name="Apellidos" value="<?= $alumno['Apellidos'] ?>">
        <input class="form-control mb-2" name="Correo" value="<?= $alumno['Correo'] ?>">
        <input class="form-control mb-2" name="Telefono" value="<?= $alumno['Telefono'] ?>">
        <input type="date" class="form-control mb-3" name="FechaNacimiento" value="<?= $alumno['FechaNacimiento'] ?>">

        <button class="btn btn-success">Guardar</button>
        <a href="index.php?accion=consultarAlumnos" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php require_once 'vista/layout/footer.php'; ?>
