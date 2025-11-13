<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Bootstrap demo</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>

<div class="container my-5">
    <div class="row">
        <div class="col-md-6">
            <h1>Bucles y Arrays</h1>
            <?php
            $productos = [
                [
                    "id" => 1,
                    "nombre" => "Coca Cola",
                    "precio" => 3500,
                    "stock" => 5
                ],
                [
                    "id" => 2,
                    "nombre" => "Pepsi",
                    "precio" => 3300,
                    "stock" => 4
                ],
                [
                    "id" => 3,
                    "nombre" => "Coca Cola Zero",
                    "precio" => 3600,
                    "stock" => 1
                ],
                [
                    "id" => 4,
                    "nombre" => "Pepsi Max",
                    "precio" => 4500,
                    "stock" => 2
                ],
                [
                    "id" => 5,
                    "nombre" => "Sprite",
                    "precio" => 5500,
                    "stock" => 0
                ],
            ];

            echo '<ul class="list-group">';

            // Recorriendo un Array con FOR
            /* for ($i=0; $i<count($productos); $i++) {
                $item = $productos[$i];
                echo '<li class="list-group-item' .($i == 0 ? ' active' : '') .'">' .$item["nombre"] .' $' .$item["precio"] .'</li>';
            } */

            // Recorriendo un array con foreach
            /* $i = 0;
            foreach ($productos as $item) {
                echo '<li class="list-group-item' .($i == 0 ? ' active' : '') .'">' .$item["nombre"] .' $' .$item["precio"] .'</li>';
                $i++;
            } */

            // Recorriendo un array con while
            $i = 0; 
            while ($i <= (count($productos) - 1)) {
                $item = $productos[$i];
                echo '<li class="list-group-item' .($i == 0 ? ' active' : '') .'">' .$item["nombre"] .' $' .$item["precio"] .'</li>';
                $i++;
            }

            echo '</ul>';
            ?>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>