<?php require_once 'vista/layout/header.php'; ?>

<div class="container mt-4">
    <h3>Detalle del Alumno</h3>

    <ul class="list-group">
        <li class="list-group-item"><b>Cédula:</b> <?= $alumno['Cedula'] ?></li>
        <li class="list-group-item"><b>Nombres:</b> <?= $alumno['Nombres'] ?></li>
        <li class="list-group-item"><b>Apellidos:</b> <?= $alumno['Apellidos'] ?></li>
        <li class="list-group-item"><b>Correo:</b> <?= $alumno['Correo'] ?></li>
        <li class="list-group-item"><b>Teléfono:</b> <?= $alumno['Telefono'] ?></li>
        <li class="list-group-item"><b>Fecha Nacimiento:</b> <?= $alumno['FechaNacimiento'] ?></li>
    </ul>

    <a href="index.php?accion=consultarAlumnos" class="btn btn-secondary mt-3">Volver</a>
</div>

<?php require_once 'vista/layout/footer.php'; ?>
