<?php
session_start();

if (!isset($_SESSION["nombre"])) {
    header('Location: index.php?error=Para acceder a esta página debe Iniciar Sesión!');
}

$imagen = isset($_POST["imagen"]) ? $_POST["imagen"] : "";
$nombre = isset($_POST["nombre"]) ? $_POST["nombre"] : "";
$email = isset($_POST["email"]) ? $_POST["email"] : "";
$clave = isset($_POST["clave"]) ? $_POST["clave"] : "";

$archivo = fopen($_SESSION["archivo"], "w");
$contenido = $imagen .";" .$nombre .";" .$email .";" .$clave;
fwrite($archivo, $contenido);
fclose($archivo);

$_SESSION["imagen"] = $imagen;
$_SESSION["nombre"] = $nombre;
$_SESSION["email"] = $email;

header('Location: dashboard.php?mensaje=Los datos se actualizaron correctamente!');
?>