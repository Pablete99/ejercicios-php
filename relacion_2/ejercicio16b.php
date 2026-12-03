<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 16B - Pablo González González</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container my-5" style="max-width: 520px;">
        <div class="card shadow border-0 rounded-4">
            <div class="card-header bg-dark text-white text-center py-3 rounded-top-4">
                <h2 class="h4 mb-0 fw-bold">Resultado</h2>
            </div>

            <div class="card-body p-4 text-center">
                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['numero'], $_POST['opcion'])) {
                    $numero = (int)$_POST['numero'];
                    $opcion = $_POST['opcion'];

                    if ($opcion === 'primo') {
                        // Lógica exacta de tu Ejercicio 15 Relación 1
                        if ($numero <= 1) {
                            echo '<div class="alert alert-warning mb-0">El número ' . $numero . ' no es primo (debe ser mayor que 1).</div>';
                        } else {
                            $esPrimo = true;
                            for ($i = 2; $i * $i <= $numero; $i++) {
                                if ($numero % $i == 0) {
                                    $esPrimo = false;
                                    break;
                                }
                            }
                            if ($esPrimo) {
                                echo '<div class="alert alert-success fs-5 mb-0">El número <strong>' . $numero . '</strong> ES primo.</div>';
                            } else {
                                echo '<div class="alert alert-danger fs-5 mb-0">El número <strong>' . $numero . '</strong> NO es primo.</div>';
                            }
                        }
                    } elseif ($opcion === 'divisores') {
                        // Lógica exacta de tu Ejercicio 16 Relación 1 (divisores resaltados en rojo y negrita)
                        echo "<h5 class='mb-3'>Divisores de $numero:</h5><div class='fs-5'>";
                        for ($i = 1; $i <= $numero; $i++) {
                            if ($numero % $i == 0) {
                                echo "<span style='color: red; font-weight: bold;'>$i </span>";
                            } else {
                                echo "<span>$i </span>";
                            }
                        }
                        echo "</div>";
                    }
                } else {
                    echo '<div class="alert alert-warning mb-0">Faltan datos del formulario.</div>';
                }
                ?>

                <a href="ejercicio16a.html" class="btn btn-primary w-100 mt-4">Volver al formulario</a>
            </div>
        </div>
    </div>

</body>
</html>