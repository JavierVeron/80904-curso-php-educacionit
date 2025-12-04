<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Clase 8 - Educación IT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <div class="container my-5">
        <div class="row">
            <div class="col">
                <?php
                include("config.php");

                // Leer un archivo
                /* $manejador = fopen(NOMBRE_ARCHIVO, "r");
                $tamano = filesize(NOMBRE_ARCHIVO);
                $contenido = fread($manejador, $tamano);
                echo $contenido;
                fclose($manejador); */

                // Guardar el contenido en un archivo
                /* $manejador = fopen(NOMBRE_ARCHIVO, "w");
                $contenido = "Las fake news difunden información falsa deliberadamente, intentando llamar la atención con contenido supuestamente “auténtico” para escandalizar a la opinión pública y manipularla.\n";
                fwrite($manejador, $contenido);
                echo "El archivo se guardó correctamente!";
                fclose($manejador); */

                // Editar el contenido en un archivo
                /* $manejador = fopen(NOMBRE_ARCHIVO, "a+");
                $contenido = "Este término es utilizado para conceptualizar la divulgación de noticias falsas que provocan un peligroso círculo de desinformación.\n";
                fwrite($manejador, $contenido);
                echo "El archivo se actualizó correctamente!";
                fclose($manejador); */

                // Leer un archivo .CSV
                /* $manejador = fopen("datos.csv", "r");
                $tamano = filesize("datos.csv");
                $contenido = '<table class="table">
                <thead>
                    <tr>
                    <th scope="col">Nombre</th>
                    <th scope="col">Apellido</th>
                    <th scope="col">Dirección</th>
                    <th scope="col">Localidad</th>
                    <th scope="col">Fecha</th>
                    </tr>
                </thead>
                <tbody>';

                while ($linea = fgetcsv($manejador, $tamano, ";")) {
                    $contenido .= '<tr>
                    <td>' .$linea[0] .'</td>
                    <td>' .$linea[1] .'</td>
                    <td>' .$linea[2] .'</td>
                    <td>' .$linea[3] .'</td>
                    <td>' .$linea[4] .'</td>
                    </tr>';
                }

                $contenido .= '</tbody>
                </table>';
                echo $contenido;
                fclose($manejador); */

                // Actualización de un archivo .CSV
                /* $manejador = fopen("datos.csv", "a+");
                $tamano = filesize("datos.csv");
                $nuevoDato = ["Javier", "Verón", "Av.San Martín 2900", "Buenos Aires", "01-12-2025"];
                fputcsv($manejador, $nuevoDato, ";");
                fclose($manejador); */
                

                // Funciones para Manejo de Archivos y Subida
                // fpassthru
                /* $manejador = fopen(NOMBRE_ARCHIVO, "r");
                $contenido = fpassthru($manejador);
                echo $contenido;
                fclose($manejador); */

                // fgets
                /* $manejador = fopen(NOMBRE_ARCHIVO, "r");
                $tamano = filesize(NOMBRE_ARCHIVO);

                if ($manejador) {
                    while (($buffer = fgets($manejador, $tamano)) !== false) {
                        //echo $buffer ."<br>";
                        $linea = explode(";", $buffer);
                        echo $linea[0] ." " .$linea[1] ."<br>";
                    }

                    if (!feof($manejador)) {
                        echo "Error: fgets() falló\n";
                    }

                    fclose($manejador);
                } */

                // file
                /* $manejador = fopen(NOMBRE_ARCHIVO, "r");
                $tamano = filesize(NOMBRE_ARCHIVO);
                $contenido = file(NOMBRE_ARCHIVO);
                //print_r($contenido);
                echo $contenido[2];
                fclose($manejador); */

                // is_writeable (devuelve false si el archivo está en solo lectura)
                /* if (is_writable(NOMBRE_ARCHIVO)) {
                    echo "Sí, se puede escribir en el archivo!";
                } else {
                    echo "No, no es posible escribir en el archivo!";
                } */

                // rewind
                /* $manejador = fopen(NOMBRE_ARCHIVO, "r+");
                fwrite($manejador, "Texto #11");
                rewind($manejador);
                fwrite($manejador, "Texto #2");
                $tamano = filesize(NOMBRE_ARCHIVO);
                $contenido = fread($manejador, $tamano);
                echo $contenido;
                fclose($manejador); */
                
                // copy (copiar)
                /* copy(NOMBRE_ARCHIVO, "backup/datos2.txt");
                echo "El archivo se copió correctamente!"; */
                
                // rename (renombrar)
                /* rename("backup/datos2.txt", "backup/datos.txt");
                echo "El archivo se renombró correctamente!"; */

                // move (mover)
                /* move_uploaded_file("datos.csv", "backup/datos2.csv");
                echo "El archivo se movió correctamente!"; */

                // unlink (eliminar)
                /* unlink("backup/datos.txt");
                echo "El archivo se eliminó correctamente!"; */

                // file_exists (verificar si existe un archivo)
                /* if (file_exists("datos.csv")) {
                    echo "Existe datos.csv!";
                } else {
                    echo "No, no existe datos.csv!";
                } */

                // fileatime
                /* $resultado = fileatime("datos.csv");
                echo date('d/m/Y H:i:s', $resultado); */

                // file_get_contents
                /* //$contenido = file_get_contents(NOMBRE_ARCHIVO);
                $contenido = file_get_contents("https://www.tascani.com.ar/", true);
                echo $contenido; */

                // pathinfo
                /* $ruta = pathinfo(NOMBRE_ARCHIVO);
                //print_r($ruta);
                echo "directorio: " .$ruta["dirname"] ."<br>";
                echo "nombre base: " .$ruta["basename"] ."<br>";
                echo "nombre: " .$ruta["filename"] ."<br>";
                echo "extesion: " .$ruta["extension"]; */

                // opendir && readdir
                /* $directorio = "./backup"; // ruta relativa
                $directorio = "C:/xampp/htdocs/educacionit/80904/"; // ruta absoluta
                
                if (is_dir($directorio)){
                    if ($dh = opendir($directorio)){
                        while (($file = readdir($dh)) !== false){
                            echo "filename:" . $file . "<br>";
                        }
                        closedir($dh);
                    }
                } */

                




                ?>
            </div>
        </div>
    </div>  
  
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>