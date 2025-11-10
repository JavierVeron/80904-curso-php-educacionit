<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Clase 2 - Educación IT</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
<?php
$peso = $_POST["peso"];
$altura = $_POST["altura"];
$resultado = $peso / ($altura * $altura);
$mensaje;

if ($resultado < 18.5) {
    $mensaje = '<div class="alert alert-warning" role="alert">Peso inferior al normal</div>';
} elseif ($resultado >= 18.5 && $resultado <= 24.9) {
    $mensaje = '<div class="alert alert-success" role="alert">Peso normal</div>';
} elseif ($resultado >= 25 && $resultado <= 29.9) {
    $mensaje = '<div class="alert alert-warning" role="alert">Peso superior al normal</div>';
} else {
    $mensaje = '<div class="alert alert-danger" role="alert">Obesidad</div>';
}
?>
<div class="container my-5">
    <div class="row">
        <div class="col text-center">
            <?php echo $mensaje; ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>


