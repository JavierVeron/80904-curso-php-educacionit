<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Clase 1 - Educación IT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <?php
    echo "<div class='text-center bg-primary text-white p-2'>Ultimas horas 60% OFF!</div>";
    ?>

    <div class="bg-light p-3">
        <img src="https://static.educacionit.com/educacionit/assets/imagotype-it-fill-v2-color.svg" alt="Educación IT">
    </div>
    
    <?php
    // Comentar 1 línea con //
    /* Comentar con más de una línea barra asterisco
    y cerrar con barra asteriscoTengo otra linea */

    /* Esto es una salida */
    /* echo "<div class='bg-dark'><h1 class='text-white display-3 p-5'>Hola Mundo!</h1></div>";
    print "<div style='color:green; background-color:grey; padding:20px;'>Hola a todos!</div>"; */

    // Variables
    /* $nombreApellido = "Juan Perez";
    $edad = 20;
    $mayorEdad = true;

    echo $nombreApellido;
    echo $edad;
    echo $mayorEdad; */

    // Declaracion de una variable (se puede volver a pisar el contenido de una variable)
    /* $nombre;
    // Asignación de un valor a una variable (escribir en una variable)
    $nombre = "Andres";
    
    // Declaración y asignación de un valor a una variable
    $apellido = "Burbano";
    $nombre = "Lucas";
    echo $nombre; */

    // Constantes (se declara y asigna por única vez, no pude volver a pisarse su contenido)
    /* const PI = 3.14;
    // Otra forma de declarar constantes es con la palabra reservada DEFINE
    define("IVA", 21);

    echo PI;
    echo IVA; */

    // Operaciones de texto (Concatenación se realiza con un punto .)
    /* $nombre = "Andres Dylan";
    $apellido = "Perez";
    $espacio = " ";
    $edad = 40;
    echo "Mi nombre es ".$nombre ." " .$apellido ." y tengo " .$edad ."<br />"; 
    echo "Mi nombre es ".$nombre .$espacio .$apellido ." y tengo " .$edad; // son iguales */

    
    // Operaciones matemáticas
    /* $valor1 = 333;
    $valor2 = 20;
    // Suma
    $resultado = $valor1 + $valor2;
    // Resta
    $resultado = $valor1 - $valor2;
    $resultado = $valor1 - (-$valor2);
    // Multiplicación (se utiliza *)
    $resultado = $valor1 * $valor2;
    // Divisón (se utiliza /)
    $resultado = $valor2 / $valor1;
    // Resto (se utiliza %)
    $resultado = $valor2 % $valor1;
    echo "El resultado es: " .$resultado;

    if ($resultado == 0) {
        echo "<p>El resultado es PAR!</p>";
    } else {
        echo "<p>El resultado es IMPAR!<p>";
    } */


    // Operaciones lógicas
    // AND (Y)
    /*
    V && V => V
    V && F => F
    F && V => F
    F && F => F
    */

    // OR (O)
    /*
    V || V => V
    V || F => V
    F || V => V
    F || F => F
    */

    $edad = 28; // esto es un integer
    $tieneDinero = true;
    $edad2 = "28"; // esto es un string

    // Validando con AND (&&)
    /* if ($edad >= 18 && $tieneDinero) {
        echo "<p>Podes tomar alcohol!";
    } else {
        echo "<p>NO, no podes tomar alcohol!";
    } */

    // Validando con OR (||)
    /* if ($edad >= 18 || $tieneDinero) {
        echo "<p>Podes tomar alcohol!";
    } else {
        echo "<p>NO, no podes tomar alcohol!";
    } */

    // Comparación (==)
    /* if ($tieneDinero == true) {
        echo "<p>Podes tomar alcohol!";
    } else {
        echo "<p>NO, no podes tomar alcohol!";
    } */
    
    // Distinto (!=)
    /* if ($tieneDinero != false) {
        echo "<p>Podes tomar alcohol!";
    } else {
        echo "<p>NO, no podes tomar alcohol!";
    } */

    // Negación (!)
    /* if ($tieneDinero) {
        echo "<p>Podes tomar alcohol!";
    } else {
        echo "<p>NO, no podes tomar alcohol!";
    } */

    /* if (!$tieneDinero) {
        echo "<p>NO, no podes tomar alcohol!";
    } else {
        echo "<p>Podes tomar alcohol!";
    } */

    // Doble Negación
    /* if (!(!$tieneDinero)) {
        echo "<p>Podes tomar alcohol!";
    } else {
        echo "<p>NO, no podes tomar alcohol!";
    } */

    // Triple igual (===) (compara valor y tipo de dato)
    /* if ($edad == $edad2) {
        echo "<p>Son iguales!";
    } else {
        echo "<p>NO, no son iguales!";
    }

    if ($edad === $edad2) {
        echo "<p>Son iguales!";
    } else {
        echo "<p>NO, no son iguales!";
    } */

    // Triple distinto (!==)
    /* if ($edad !== $edad2) {
        echo "<p>Son distintos!";
    } else {
        echo "<p>NO, no son distintos!";
    } */


    // Variables superglobales
    /* $_GET["nombre"] = "Juan";
    $_GET["apellido"] = "Perez";

    echo $_GET["nombre"] . " " .$_GET["apellido"]; */

    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>


