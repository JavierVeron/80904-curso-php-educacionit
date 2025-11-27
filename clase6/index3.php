<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Clase 6 - Educación IT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <div class="container my-5">
        <div class="row">
            <h1>MySQL (PDO)</h1>
            <?php
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "educacionit";

            // Crear la conexión
            $conexion = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Checkear la conexión
            if (!$conexion) {
                die("Connection failed: " . $conexion->connect_error);
            }

            // Armo la consulta
            $sql = "SELECT * FROM productos";
            // Preparar la consulta
            $sentencia = $conexion->prepare("SELECT * FROM productos"); 
            // Ejecutar la consulta
            $sentencia->execute();
            // Guardar el resultado
            $resultado = $sentencia->setFetchMode(PDO::FETCH_ASSOC); 
            $filas = $sentencia->fetchAll();

            // Validar si la consulta devuelve una o más filas
            $salida = "";

            foreach ($filas as $fila) {
                $salida .= '<div class="col-md-4">';
                $salida .= '<div class="card">';
                $salida .= '<img src=' .$fila["imagen"] .' class="card-img-top" alt=' .$fila["nombre"] .' />';
                $salida .= '<div class="card-body">';
                $salida .= '<h5 class="card-title">' .$fila["nombre"] .'</h5>';
                $salida .= '<p class="card-text"><b>$' .$fila["precio"] .'</b></p>';
                $salida .= '</div>';
                $salida .= '</div>';
                $salida .= '</div>';
            }

            echo $salida;

            // Cerrar la conexión
            $conexion = null;
            ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>






