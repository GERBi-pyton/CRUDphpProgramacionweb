<?php
$conexion = mysqli_connect("localhost","root","","utesa") or die("Error de conexion");
$reg = mysqli_query($conexion, "SELECT * FROM estudiante") or die("ERROR: " . mysqli_error($conexion));
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estudiantes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Lista de Estudiantes</h4>
        <a href="crear.php" class="btn btn-primary btn-sm">+ Nuevo</a>
    </div>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>NOMBRE</th>
                <th>APELLIDO</th>
                <th>CORREO</th>
                <th>TELEFONO</th>
                <th>MATRICULA</th>
                <th>ACCIONES</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($reg)): ?>
            <tr>
                <td><?php echo $row['ID_estudiante']; ?></td>
                <td><?php echo $row['nombre']; ?></td>
                <td><?php echo $row['apellido']; ?></td>
                <td><?php echo $row['correo']; ?></td>
                <td><?php echo $row['telefono']; ?></td>
                <td><?php echo $row['matricula']; ?></td>
                <td>
                    <a href="ver.php?id=<?php echo $row['ID_estudiante']; ?>" class="btn btn-info btn-sm">Ver</a>
                    <a href="actualizar.php?id=<?php echo $row['ID_estudiante']; ?>" class="btn btn-warning btn-sm">Actualizar</a>
                    <a href="eliminar.php?id=<?php echo $row['ID_estudiante']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar?')">Eliminar</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
