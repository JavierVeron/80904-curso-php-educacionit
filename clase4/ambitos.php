<?php
$nombre1 = "Andres"; // Esto es una variable simple, definida en un ámbito global
//echo $nombre1;

function saludar() {
    $nombre2 = "Juan"; // Una variable local (el ámbito de esta variable solo es dentro de la función)

    return $nombre2;
}

function saludar2() {
    global $nombre1;

    return $nombre1 ." Perez";
}

echo saludar() ."<br>";
//echo $nombre2;
echo saludar2();