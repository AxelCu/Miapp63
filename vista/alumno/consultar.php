<?php require_once 'vista/layout/header.php'; ?>

<div class="container mt-4">
    <h3 class="mb-3">Consulta de Alumnos</h3>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Cédula</th>
                <th>Nombres</th>
                <th>Apellidos</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>Fecha Nacimiento</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($alumnos as $a): ?>
            <tr>
                <td><?= $a['Id'] ?></td>
                <td><?= $a['Cedula'] ?></td>
                <td><?= $a['Nombres'] ?></td>
                <td><?= $a['Apellidos'] ?></td>
                <td><?= $a['Correo'] ?></td>
                <td><?= $a['Telefono'] ?></td>
                <td><?= $a['FechaNacimiento'] ?></td>
                <td class="text-center">
                    <a href="index.php?accion=verAlumno&id=<?= $a['Id'] ?>" class="btn btn-info btn-sm">👁</a>
                    <a href="index.php?accion=editarAlumno&id=<?= $a['Id'] ?>" class="btn btn-warning btn-sm">✏</a>
                    <a href="index.php?accion=eliminarAlumno&id=<?= $a['Id'] ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('¿Eliminar alumno?');">🗑</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once 'vista/layout/footer.php'; ?>
