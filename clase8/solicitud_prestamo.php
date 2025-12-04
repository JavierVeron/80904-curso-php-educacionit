<?php
$prestamo = $_POST["prestamo"] ? $_POST["prestamo"] : 0; 
$dni = $_POST["dni"] ? $_POST["dni"] : 0; 
$email = $_POST["email"] ? $_POST["email"] : "";
$sexo = $_POST["sexo"] ? $_POST["sexo"] : "Masculino";

$archivo = "prestamos.txt";
$handler = fopen($archivo, "a+");
$contenido = $prestamo .";" .$dni .";" .$email .";" .$sexo ."\n";
fwrite($handler, $contenido);
fclose($handler);

header('Location: form_prestamos.php?mensaje=Gracias por enviar su Solicitud! Nos comunicaremos brevemente!');
?>