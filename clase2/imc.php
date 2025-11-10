<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Clase 2 - Educación IT</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
<div class="container my-5">
    <div class="row">
        <div class="col-md-4 offset-md-4">
            <h1>Calculadora de IMC</h1>
            <form method="post" action="calcular_imc.php">
                <div class="mb-3">
                    <label class="form-label">Peso</label>
                    <input type="text" class="form-control" name="peso">
                </div>
                <div class="mb-3">
                    <label class="form-label">Altura (en mts)</label>
                    <input type="text" class="form-control" name="altura">
                </div>
                <button type="submit" class="btn btn-primary">Calcular</button>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>