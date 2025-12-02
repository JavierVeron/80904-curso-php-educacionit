<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Clase 7 - Educación IT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  </head>
  <body>
    <div class="container my-5">
        <div class="row">
            <div class="col-md-12">
                <a href="usuarios.php" class="text-dark text-decoration-none"><h1>CRUD de Usuarios</h1></a>
                <?php
                include("config.php");

                try {
                    $db = new PDO("mysql:host=" .SERVERNAME .";dbname=" .DBNAME, USERNAME, PASSWORD);
                    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                    if (isset($_GET["accion"]) && $_GET["accion"] == "editar") {
                        if (!isset($_GET["id"]) || empty(trim($_GET["id"]))) {
                            throw new PDOException("Debe especificar un valor en el campo Id!");
                        }

                        $stmt = $db->prepare("SELECT * FROM usuarios WHERE id = :id");
                        $stmt->bindParam("id", $_GET["id"], PDO::PARAM_STR);
                        $stmt->execute();
                        $fila = $stmt->fetch();
                    } else if (isset($_GET["accion"]) && $_GET["accion"] == "eliminar") {
                        if (!isset($_GET["id"]) || empty(trim($_GET["id"]))) {
                            throw new PDOException("Debe especificar un valor en el campo Id!");
                        }

                        $stmt = $db->prepare("DELETE FROM usuarios WHERE id = :id");
                        $stmt->bindParam("id", $_GET["id"], PDO::PARAM_STR);
                        $stmt->execute();
                        $estado = "ok";
                        $mensaje = "Se eliminó el Usuario: " .$_GET["id"] ." correctamente!";
                        header('Location: usuarios.php?estado=' .$estado .'&mensaje=' .$mensaje);
                    } else if (isset($_POST["accion"]) && $_POST["accion"] == "agregar") {
                        if (!isset($_POST["nombre"]) || empty(trim($_POST["nombre"]))) {
                            throw new PDOException("El campo Nombre está vacío!");
                        }

                        if (!isset($_POST["apellido"]) || empty(trim($_POST["apellido"]))) {
                            throw new PDOException("El campo Apellido está vacío!");
                        }

                        if (!isset($_POST["email"]) || empty(trim($_POST["email"]))) {
                            throw new PDOException("El campo Email está vacío!");
                        }

                        $stmt = $db->prepare("INSERT INTO usuarios (nombre, apellido, email) VALUES (:nombre, :apellido, :email)");
                        $stmt->bindParam("nombre", $_POST["nombre"], PDO::PARAM_STR);
                        $stmt->bindParam("apellido", $_POST["apellido"], PDO::PARAM_STR);
                        $stmt->bindParam("email", $_POST["email"], PDO::PARAM_STR);
                        $stmt->execute();
                        $estado = "ok";
                        $mensaje = "Se agrego el Usuario correctamente!";
                        header('Location: usuarios.php?estado=' .$estado .'&mensaje=' .$mensaje);
                    } else if (isset($_POST["accion"]) && $_POST["accion"] == "editar") {
                        if (!isset($_POST["id"]) || empty(trim($_POST["id"]))) {
                            throw new PDOException("El campo Id está vacío!");
                        }

                        if (!isset($_POST["nombre"]) || empty(trim($_POST["nombre"]))) {
                            throw new PDOException("El campo Nombre está vacío!");
                        }

                        if (!isset($_POST["apellido"]) || empty(trim($_POST["apellido"]))) {
                            throw new PDOException("El campo Apellido está vacío!");
                        }

                        if (!isset($_POST["email"]) || empty(trim($_POST["email"]))) {
                            throw new PDOException("El campo Email está vacío!");
                        }

                        $stmt = $db->prepare("UPDATE usuarios SET nombre = :nombre, apellido = :apellido, email = :email WHERE id = :id");
                        $stmt->bindParam("id", $_POST["id"], PDO::PARAM_STR);
                        $stmt->bindParam("nombre", $_POST["nombre"], PDO::PARAM_STR);
                        $stmt->bindParam("apellido", $_POST["apellido"], PDO::PARAM_STR);
                        $stmt->bindParam("email", $_POST["email"], PDO::PARAM_STR);
                        $stmt->execute();
                        $estado = "ok";
                        $mensaje = "Se editó el Usuario: " .$_POST["id"] ." correctamente!";
                        header('Location: usuarios.php?estado=' .$estado .'&mensaje=' .$mensaje);
                    }
                } catch (PDOException $e) {
                    echo '<div class="col">
                        <div class="alert alert-danger" role="alert">Error: <b>' .$e->getMessage() .'</b></div>
                        </div>';
                }

                if (isset($_GET["mensaje"]) && !empty($_GET["mensaje"])) {
                    echo '<div class="alert ' .($_GET["estado"] == "ok" ? "alert-success" : "alert-danger") .' my-3" role="alert">' .$_GET["mensaje"] .'</div>';
                }
                ?>                

                <form method="POST" action="usuarios.php" class="row g-3 my-3">
                    <div class="col-auto">
                        <label for="nombre" class="visually-hidden">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre" value="<?php echo isset($fila["nombre"]) ? $fila["nombre"] : ""; ?>">
                    </div>
                    <div class="col-auto">
                        <label for="apellido" class="visually-hidden">Apellido</label>
                        <input type="text" class="form-control" id="apellido" name="apellido" placeholder="Apellido" value="<?php echo isset($fila["apellido"]) ? $fila["apellido"] : ""; ?>">
                    </div>
                    <div class="col-auto">
                        <label for="email" class="visually-hidden">Email</label>
                        <input type="text" class="form-control" id="email" name="email" placeholder="Email" value="<?php echo isset($fila["email"]) ? $fila["email"] : ""; ?>">
                    </div>
                    <input type="hidden" name="accion" value="<?php echo isset($_GET["accion"]) && $_GET["accion"] == "editar" ? "editar" : "agregar"; ?>">
                    <input type="hidden" name="id" value="<?php echo isset($fila["id"]) ? $fila["id"] : 0; ?>">
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary mb-3"><?php echo isset($_GET["accion"]) && $_GET["accion"] == "editar" ? "Editar Usuario" : "Agregar Usuario"; ?> <i class="bi bi-plus-square"></i></button>
                    </div>
                </form>
                <?php
                $stmt = $db->prepare("SELECT * FROM usuarios");
                $stmt->execute();
                $filas = $stmt->fetchAll(); 

                if (count($filas) > 0) {
                    $salida = '<table class="table">
                    <thead>
                        <tr>
                        <th class="col text-center">#</th>
                        <th class="col text-center">Nombre</th>
                        <th class="col text-center">Apellido</th>
                        <th class="col text-center">Email</th>
                        <th class="col text-end">&nbsp;</th>
                        </tr>
                    </thead>
                    <tbody>';

                    foreach ($filas as $fila) {
                        $salida .= '<tr>';
                        $salida .= '<td class="text-center">' .$fila["id"] .'</td>';
                        $salida .= '<td class="text-center">' .$fila["nombre"] .'</td>';
                        $salida .= '<td class="text-center">' .$fila["apellido"] .'</td>';
                        $salida .= '<td class="text-center">' .$fila["email"] .'</td>';
                        $salida .= '<td class="text-end"><a href="usuarios.php?accion=editar&id=' .$fila["id"] .'" class="btn btn-warning" title="Editar Usuario"><i class="bi bi-pencil-square"></i></a><a href="usuarios.php?accion=eliminar&id=' .$fila["id"] .'" class="btn btn-danger ms-1" title="Eliminar Usuario"><i class="bi bi-trash"></i></a></td>';
                        $salida .= '</tr>';
                    }

                    $salida .= '</tbody>
                    </table>';

                    echo $salida;
                } else {
                    echo '<div class="col">
                    <div class="alert alert-danger" role="alert">No se encontraron resultados!</div>
                    </div>';
                }

                // Cerrar la conexión
                $db = null;
                ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>