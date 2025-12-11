<?php
$email = isset($_POST["email"]) ? $_POST["email"] : "";
$clave = isset($_POST["clave"]) ? $_POST["clave"] : "";

if ($email == "") {
    header('Location: index.php?error=Debe ingresar el Email!');
} else if ($clave == "") {
    header('Location: index.php?error=Debe ingresar la Contraseña!');
}

define("ARCHIVO", "datos.txt");

$archivo = fopen(ARCHIVO, "r");
$tamano = filesize(ARCHIVO);
$contenido = fread($archivo, $tamano);
fclose($archivo);
$datos = explode(";", $contenido);

if ($email == $datos[2] && $clave == $datos[3]) {
    session_start();
    $_SESSION["archivo"] = ARCHIVO;
    $_SESSION["imagen"] = $datos[0];
    $_SESSION["nombre"] = $datos[1];
    $_SESSION["email"] = $datos[2];
    $_SESSION["fecha"] = date("d-m-Y");
    $_SESSION["hora"] = date("H:i:s");

    header('Location: dashboard.php');      
} else {
    header('Location: index.php?error=Ingrese correctamente el Email y la Contraseña!');
}