<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Clase 7 - Educación IT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <div class="container my-5">
        <div class="row">
            <?php
            include("config.php");
            $id = isset($_GET["id"]) && !empty($_GET["id"]) ? $_GET["id"] : "";

            // Conexión con la función mysqli
            /* // Crear la conexión
            $conexion = mysqli_connect(SERVERNAME, USERNAME, PASSWORD, DBNAME);
            // Checkear la conexión
            if ($conexion->connect_error) {
                die("Connection failed: " . $conexion->connect_error);
            }

            // Armo la consulta
            if ($id) {
                $sql = "SELECT * FROM productos WHERE id = " .$id;
                die($sql);
            } else {
                $sql = "SELECT * FROM productos";
            }

            // Ejecutar la consulta
            $resultado = $conexion->query($sql); */

            // Conexión con el objeto PDO
            /* $conexion = new PDO("mysql:host=" .SERVERNAME .";dbname=" .DBNAME, USERNAME, PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // Preparar la consulta
            $sentencia = $conexion->prepare("SELECT * FROM productos WHERE id = :id");
            $sentencia->bindValue(":id", $id, PDO::PARAM_INT);
            // Ejecutar la consulta
            $sentencia->execute();
            // Guardar el resultado
            $resultado = $sentencia->setFetchMode(PDO::FETCH_ASSOC); 
            $filas = $sentencia->fetchAll();

            if (count($filas) > 0) {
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
            } else {
                echo '<div class="col">
                <div class="alert alert-danger" role="alert">No se encontraron resultados!</div>
                </div>';
            } */

            // Misma consulta pero validandola con Try / Catch
            /* function inverse($x) {
                if (!$x) {
                    throw new Exception('División por cero.');
                }
                return 1/$x;
            }

            try {
                echo inverse(5) . "\n";
                echo inverse(0) . "\n";
            } catch (Exception $e) {
                echo 'Excepción recibida: ',  $e->getMessage(), "\n";
            }

            // Continuar la ejecución
            echo "¡Hola mundo!\n"; */

            try {
                $conexion = new PDO("mysql:host=" .SERVERNAME .";dbname=" .DBNAME, USERNAME, PASSWORD);
                $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                // Preparar la consulta
                if (intval($id) == 0) {
                    throw new Exception("'Id' No es un valor entero!");
                }

                $sentencia = $conexion->prepare("SELECT * FROM productos WHERE id = :id");
                $sentencia->bindValue(":id", $id, PDO::PARAM_INT);
                // Ejecutar la consulta
                $sentencia->execute();
                // Guardar el resultado
                $filas = $sentencia->fetchAll(); 

                if (count($filas) > 0) {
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
                } else {
                    echo '<div class="col">
                    <div class="alert alert-danger" role="alert">No se encontraron resultados!</div>
                    </div>';
                }
            } catch (Exception $e) {
                echo '<div class="col">
                    <div class="alert alert-danger" role="alert">' .$e->getMessage() .'</div>
                    </div>';
            }

            // Cerrar la conexión
            $conexion = null;
            ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>