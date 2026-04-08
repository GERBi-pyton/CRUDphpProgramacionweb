<?php
$conexion = mysqli_connect("localhost","root","","utesa") or die("Error de conexion");

$id        = (int)$_POST['id'];
$nombre    = mysqli_real_escape_string($conexion, $_POST['nombre']);
$apellido  = mysqli_real_escape_string($conexion, $_POST['apellido']);
$correo    = mysqli_real_escape_string($conexion, $_POST['correo']);
$telefono  = mysqli_real_escape_string($conexion, $_POST['telefono']);
$matricula = mysqli_real_escape_string($conexion, $_POST['matricula']);

$sql = "UPDATE estudiante SET
            nombre    = '$nombre',
            apellido  = '$apellido',
            correo    = '$correo',
            telefono  = '$telefono',
            matricula = '$matricula'
        WHERE ID_estudiante = $id";

if(mysqli_query($conexion, $sql)){
    header("Location: index.php");
    exit();
} else {
    echo "Error al actualizar: " . mysqli_error($conexion);
      
}
?>
