<?php
$prestamo = $_POST["prestamo"] ? $_POST["prestamo"] : 0; 
$dni = $_POST["dni"] ? $_POST["dni"] : 0; 
$email = $_POST["email"] ? $_POST["email"] : "";
$sexo = $_POST["sexo"] ? $_POST["sexo"] : "Masculino";
$imagen_frente = $_FILES["imagen_frente"];
$imagen_reverso = $_FILES["imagen_reverso"];
$fecha = date("d-m-Y_H-i-s");
$nombre_imagen_frente = $fecha ."-frente.jpg";
$nombre_imagen_reverso = $fecha ."-reverso.jpg";

if ($imagen_frente["type"] != "image/jpeg" || $imagen_reverso["type"] != "image/jpeg") {
    header('Location: form_upload.php?error=Solo se permiten archivo con extensión .JPG!');
}

// Guardar los datos en un archivo de texto
$archivo = "prestamos_upload.txt";
$handler = fopen($archivo, "a+");
$contenido = $prestamo .";" .$dni .";" .$email .";" .$nombre_imagen_frente .";" .$nombre_imagen_reverso .";" .$sexo ."\n";
fwrite($handler, $contenido);
fclose($handler);

// Mover los archivos subidos a un directorio
move_uploaded_file($imagen_frente["tmp_name"], "uploads/" .$nombre_imagen_frente);
move_uploaded_file($imagen_reverso["tmp_name"], "uploads/" .$nombre_imagen_reverso);

// Redirección
header('Location: form_upload.php?mensaje=Gracias por enviar su Solicitud! Nos comunicaremos brevemente!');
?>