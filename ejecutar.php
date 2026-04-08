<?php
$conexion = mysqli_connect("localhost","root","","utesa") or die("Error de conexion");

$nombre    = mysqli_real_escape_string($conexion, $_POST['nombre']);
$apellido  = mysqli_real_escape_string($conexion, $_POST['apellido']);
$correo    = mysqli_real_escape_string($conexion, $_POST['correo']);
$telefono  = mysqli_real_escape_string($conexion, $_POST['telefono']);
$matricula = mysqli_real_escape_string($conexion, $_POST['matricula']);

$sql = "INSERT INTO estudiante (nombre, apellido, correo, telefono, matricula)
        VALUES ('$nombre','$apellido','$correo','$telefono','$matricula')";

if(mysqli_query($conexion, $sql)){
    header("Location: index.php");
    exit();
} else {
    echo "Error al guardar: " . mysqli_error($conexion);
}
?>
