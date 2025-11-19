<?php
// Manejo de Strings
//$texto = "PHP y MySQL";

// Convertir todo nuestro en mayúsculas
/* echo strtoupper($texto); */
// Convertir todo nuestro en minúsculas
/* echo strtolower($texto); */
// Devuelve la longitud de caracteres
/* echo strlen($texto); */
// Permite obtener texto intermedio
/* echo substr($texto, 3, 8); */

// Preg_grep y Preg_match
// Preg_grep => Nos devuelve un array resultante de la condición de la expresión regular
/* $valores = ["hola", 23, "aa", 45];
// return all array elements containing floating point numbers
$resultado = preg_grep("/^(\d+)?+$/", $valores);

echo "<pre>";
var_dump($resultado);
echo "</pre>"; */

// Preg_match => Nos devuelve un array resultante de la condición de la expresión regular
/* $valores = ["hola", 23, "aa", 45];
// return all array elements containing floating point numbers
preg_match('/(hola)/', implode(",", $valores), $resultado, PREG_OFFSET_CAPTURE);

echo "<pre>";
var_dump($resultado);
echo "</pre>"; */

// Str_replace
/* $textoOriginal = "Curso de JAVA";
$textoModificado = str_replace("JAVA", "PHP!!!", $textoOriginal);
echo $textoModificado; */


// Manejo de Números
/* $numero = 7.5; // En valores 0.5 la función round redondea para arriba.

// Redondea números
echo round($numero) ."<br />";
// Redondea números para arriba
echo ceil($numero) ."<br />";
// Redondea números para abajo
echo floor($numero) ."<br />"; */


// Funciones para Manejo de Tipos de Datos
$numero = 10.25;
// Intval
/* $numero2 = intval($numero);
var_dump($numero);
var_dump($numero2); */

// Floatval
/* $numero2 = floatval($numero);
var_dump($numero);
var_dump($numero2); */

// Strval
/* $resultado = strval($numero);
var_dump($numero);
var_dump($resultado); */

// Ejemplo
/* $numero = 30;
$cadena = "Hola, tengo " .$numero;
var_dump($cadena); */

// Boolval
/* $texto = 30 > 20;
$texto2 = boolval($texto);
var_dump($texto);
var_dump($texto2); */

// isset => Permite validar si existe una determinada variable, también podemos validar en array asociativos
/* if (isset($texto)) {
    echo "Existe el texto!";
} else {
    echo "No existe el texto!";
} */

$productos = [
    "id" => 1,
    "nombre" => "Coca Cola",
    "precio" => 4000
];

/* if (isset($productos["precio"])) {
    if ($productos["precio"] > 2000) {
        echo "Existe el producto!";
    } else {
        echo "No existe el producto! #1";
    }
} else {
    echo "No existe el producto! #2";
} */

// Unset => eliminar una variable, también podemos utilizar para eliminar una clave de un array asociativo
/* $curso = "PHP";
unset($curso); // Elimina por completo la variable
var_dump($curso); */

/* unset($productos); // Elimina el array asociativo completo
unset($productos["precio"]); // Elimina solo una propiedad del array asociativo
var_dump($productos); */

// Funciones is_(tipo de dato)
//$valor = "10";
//$valor = 10;
/* $valor = [10, 20];
$valor = true;
?>
<p><?php echo is_string($valor) ? "La variable es un String!" : "No, no es un String!"; ?></p>
<p><?php echo is_integer($valor) ? "La variable es un Entero!" : "No, no es un Entero!"; ?></p>
<p><?php echo is_array($valor) ? "La variable es un Array!" : "No, no es un Array!"; ?></p>
<p><?php echo is_bool($valor) ? "La variable es un Boolean!" : "No, no es un Boolean!"; ?></p> */


// Validación de un email
$email = "javier.veron@gmail.com";

if (preg_match('/[a-z]*[@][a-z]*[.][a-z]*/', $email)) {
    echo "El email es válido!";
} else {
    echo "El email no es válido!";
}