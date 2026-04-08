<?php
$conexion = mysqli_connect("localhost","root","","utesa") or die("Error de conexion");

$id = (int)$_GET['id'];

$sql = "DELETE FROM estudiante WHERE ID_estudiante = $id";

if(mysqli_query($conexion, $sql)){
    header("Location: index.php");
    exit();
} else {
    echo "Error al eliminar: " . mysqli_error($conexion);
}
?>
