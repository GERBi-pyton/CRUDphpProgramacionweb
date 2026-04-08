<?php
$conexion = mysqli_connect("localhost","root","","utesa") or die("Error de conexion");

$id  = (int)$_GET['id'];
$reg = mysqli_query($conexion, "SELECT * FROM estudiante WHERE ID_estudiante = $id") or die(mysqli_error($conexion));
$row = mysqli_fetch_assoc($reg);

if(!$row){ echo "Estudiante no encontrado."; exit(); }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ver Estudiante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4" style="max-width:500px">
    <h4>Detalle del Estudiante</h4>
    <table class="table table-bordered">
        <tr><th>ID</th><td><?php echo $row['ID_estudiante']; ?></td></tr>
        <tr><th>Nombre</th><td><?php echo $row['nombre']; ?></td></tr>
        <tr><th>Apellido</th><td><?php echo $row['apellido']; ?></td></tr>
        <tr><th>Correo</th><td><?php echo $row['correo']; ?></td></tr>
        <tr><th>Teléfono</th><td><?php echo $row['telefono']; ?></td></tr>
        <tr><th>Matrícula</th><td><?php echo $row['matricula']; ?></td></tr>
    </table>
    <a href="index.php" class="btn btn-secondary btn-sm">Volver</a>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
