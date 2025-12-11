<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Clase 9 - Educación IT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <div class="container my-5">
        <div class="row">
            <div class="col-md-4 offset-md-4">
                <?php
                session_start();

                if (!isset($_SESSION["nombre"])) {
                    header('Location: index.php?error=Para acceder a esta página debe Iniciar Sesión!');
                }

                if (isset($_GET["mensaje"])) {
                    echo '<div class="alert alert-primary my-3" role="alert">' .$_GET["mensaje"] .'</div>';
                }
                ?>
                <h1 class="fw-bold">Dashboard</h1>
                <div class="card" style="width: 18rem;">
                    <img src="<?php echo $_SESSION["imagen"]; ?>" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Hola, <?php echo $_SESSION["nombre"]; ?> (<?php echo $_SESSION["email"]; ?>)</h5>
                        <p><a href="perfil.php" class="btn btn-primary">Modificar Perfil</a></p>
                        <p class="card-text">Fecha: <b><?php echo $_SESSION["fecha"] ." " .$_SESSION["hora"]; ?></b></p>
                        <a href="logout.php" class="btn btn-danger">Cerrar Sesión</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>