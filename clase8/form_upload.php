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
                if (isset($_GET["error"])) {
                    echo '<div class="alert alert-danger text-center" role="alert">' .$_GET["error"] .'</div>';
                }

                if (isset($_GET["mensaje"])) {
                    echo '<div class="alert alert-success text-center" role="alert">' .$_GET["mensaje"] .'</div>';
                }
                ?>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 offset-md-4">
                <form method="post" action="upload.php" enctype="multipart/form-data">
                    <div class="mb-3 text-center py-3" style="background-color:#006644;">
                        <a href="./form_upload.php">
                            <img src="https://ikiwi.net.ar/solicitar-prestamo/_ipx/s_100x44/logo.png" alt="Kiwi">
                        </a>
                    </div>
                    <div class="mb-3">
                        <label for="prestamo" class="form-label">Préstamo</label>
                        <input type="number" class="form-control" name="prestamo" required>
                    </div>
                    <div class="mb-3">
                        <label for="dni" class="form-label">DNI</label>
                        <input type="number" class="form-control" name="dni" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="imagen_frente" class="form-label">Imagen Frente</label>
                        <input type="file" class="form-control" name="imagen_frente" required>
                    </div>
                    <div class="mb-3">
                        <label for="imagen_reverso" class="form-label">Imagen Reverso</label>
                        <input type="file" class="form-control" name="imagen_reverso" required>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="sexo" value="Masculino" checked>
                            <label class="form-check-label" for="radioDefault1">Masculino</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="sexo" value="Femenino">
                            <label class="form-check-label" for="radioDefault2">Femenino</label>
                        </div>
                    </div>                    
                    <button type="submit" class="btn btn-primary">Enviar</button>
                </form>
            </div>
        </div>
    </div>  
  
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>