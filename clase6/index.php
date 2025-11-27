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
            <h1>MySQL (Procedural)</h1>
            <?php
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "educacionit";

            // Crear la conexión
            $conexion = mysqli_connect($servername, $username, $password, $dbname);
            // Checkear la conexión
            if ($conexion->connect_error) {
                die("Connection failed: " . $conexion->connect_error);
            }

            // Armo la consulta
            $sql = "SELECT * FROM productos id";
            // Ejecutar la consulta
            $resultado = $conexion->query($sql);

            // Validar si la consulta devuelve una o más filas
            if ($resultado->num_rows > 0) {
                $salida = "";

                // Opción #1 => Función mysqli_fetch_assoc
                /* while ($fila = mysqli_fetch_assoc($resultado)) {
                    $salida .= '<div class="col-md-4">';
                    $salida .= '<div class="card">';
                    $salida .= '<img src=' .$fila["imagen"] .' class="card-img-top" alt=' .$fila["nombre"] .' />';
                    $salida .= '<div class="card-body">';
                    $salida .= '<h5 class="card-title">' .$fila["nombre"] .'</h5>';
                    $salida .= '<p class="card-text"><b>$' .$fila["precio"] .'</b></p>';
                    $salida .= '</div>';
                    $salida .= '</div>';
                    $salida .= '</div>';
                } */

                // Opción #2 => Método fetch_assoc()
                /* while ($fila = $resultado->fech()) {
                    $salida .= '<div class="col-md-4">';
                    $salida .= '<div class="card">';
                    $salida .= '<img src=' .$fila["imagen"] .' class="card-img-top" alt=' .$fila["nombre"] .' />';
                    $salida .= '<div class="card-body">';
                    $salida .= '<h5 class="card-title">' .$fila["nombre"] .'</h5>';
                    $salida .= '<p class="card-text"><b>$' .$fila["precio"] .'</b></p>';
                    $salida .= '</div>';
                    $salida .= '</div>';
                    $salida .= '</div>';
                } */

                // Opción #3 => Foreach
                foreach ($resultado as $fila) {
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
            } else {
                echo '<div class="col">
                <div class="alert alert-danger" role="alert">No se encontraron resultados!</div>
                </div>';
            }

            // Cerrar la conexión
            $conexion->close();
            ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>






