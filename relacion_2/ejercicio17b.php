<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 17B - Pablo González González</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary">

    <div class="container my-5" style="max-width: 540px;">
        <div class="card shadow border-0 rounded-4">
            <div class="card-header bg-dark text-white text-center py-3 rounded-top-4">
                <h2 class="h4 mb-0 fw-bold">Resultados</h2>
            </div>

            <div class="card-body p-4">
                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['dividendo'], $_POST['divisor'], $_POST['opciones'])) {
                    $dividendo = (int)$_POST['dividendo'];
                    $divisor = (int)$_POST['divisor'];
                    $opciones = $_POST['opciones'];

                    // Lógica exacta de tu Ejercicio 17 Relación 1
                    $cociente = 0;
                    $resto = $dividendo;
                    while ($resto >= $divisor) {
                        $resto = $resto - $divisor;
                        $cociente++;
                    }

                    // Cálculo del MCD por Euclides
                    $a = $dividendo;
                    $b = $divisor;
                    while ($b != 0) {
                        $r = $a % $b;
                        $a = $b;
                        $b = $r;
                    }
                    $mcd = $a;

                    echo "<p class='text-center'>Operación: <strong>$dividendo / $divisor</strong></p>";
                    echo "<ul class='list-group'>";
                    if (in_array('cociente', $opciones)) {
                        echo "<li class='list-group-item d-flex justify-content-between'><span>Cociente:</span> <strong>$cociente</strong></li>";
                    }
                    if (in_array('resto', $opciones)) {
                        echo "<li class='list-group-item d-flex justify-content-between'><span>Resto:</span> <strong>$resto</strong></li>";
                    }
                    if (in_array('mcd', $opciones)) {
                        echo "<li class='list-group-item d-flex justify-content-between'><span>MCD (Euclides):</span> <strong>$mcd</strong></li>";
                    }
                    echo "</ul>";
                } else {
                    echo '<div class="alert alert-warning mb-0">Faltan datos o no marcaste ninguna opción.</div>';
                }
                ?>

                <a href="ejercicio17a.html" class="btn btn-primary w-100 mt-4">Volver al formulario</a>
            </div>
        </div>
    </div>

</body>
</html>