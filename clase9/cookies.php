<?php
// Crear una cookie
//setcookie("nombre", "Andres Burbano", time() + 50);

// Validar una cookie
if (isset($_COOKIE["nombre"])) {
    // Leer una cookie
    echo "<p>Hola, mi nombre es: <b>" .$_COOKIE["nombre"] ."</b></p>";
    //$_COOKIE["nombre"] = "Lucas Conde"; // Esto no modifica físicamente a la cookie
    //setcookie("nombre", "Lucas Conde"); // Si no existe crea la cookie y si existe te la sobreescribe
} else {
    echo "<p>No hay Usuarios registrados!</p>";
}