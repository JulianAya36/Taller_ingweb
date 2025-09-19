<?php 
include("conexion.php");
$nombre = htmlspecialchars($_POST["nombre"] ?? "");
if ($nombre === "") { echo "Nombre requerido."; exit; }
$query = "INSERT INTO usuarios(nombre) VALUES(?)";
$stmt = mysqli_prepare($conexion, $query);
mysqli_stmt_bind_param($stmt, 's', $nombre);
mysqli_stmt_execute($stmt);
echo "Usuario registrado. <a href='listar.php'>Ver lista</a>";
?>