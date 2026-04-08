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
    <title>Actualizar Estudiante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4" style="max-width:500px">
    <h4>Actualizar Estudiante</h4>
    <form action="ejecutar_actualizar.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $row['ID_estudiante']; ?>">
        <div class="mb-2">
            <label>Nombre:</label>
            <input type="text" name="nombre" class="form-control" value="<?php echo $row['nombre']; ?>" required>
        </div>
        <div class="mb-2">
            <label>Apellido:</label>
            <input type="text" name="apellido" class="form-control" value="<?php echo $row['apellido']; ?>" required>
        </div>
        <div class="mb-2">
            <label>Correo:</label>
            <input type="email" name="correo" class="form-control" value="<?php echo $row['correo']; ?>" required>
        </div>
        <div class="mb-2">
            <label>Teléfono:</label>
            <input type="text" name="telefono" class="form-control" value="<?php echo $row['telefono']; ?>" required>
        </div>
        <div class="mb-2">
            <label>Matrícula:</label>
            <input type="text" name="matricula" class="form-control" value="<?php echo $row['matricula']; ?>" required>
        </div>
        <button type="submit" class="btn btn-warning mt-2">Actualizar</button>
        <a href="index.php" class="btn btn-secondary mt-2">Cancelar</a>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
