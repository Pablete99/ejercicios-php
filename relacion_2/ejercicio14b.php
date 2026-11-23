<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 14B - Pablo González González</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container my-5" style="max-width: 520px;">
        <div class="card shadow border-0 rounded-4">
            <div class="card-header bg-dark text-white text-center py-3 rounded-top-4">
                <h2 class="h4 mb-0 fw-bold">Calificación Obtenida</h2>
            </div>

            <div class="card-body p-4">
                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nota'])) {
                    $nota = (int)$_POST['nota'];
                    $calificacion = "";
                    $colorBarra = "bg-primary";

                    // Misma estructura condicional de tu Ejercicio 12 de la Relación 1
                    if ($nota >= 1 && $nota <= 4) {
                        $calificacion = "Insuficiente";
                        $colorBarra = "bg-danger";
                    } elseif ($nota == 5) {
                        $calificacion = "Suficiente";
                        $colorBarra = "bg-warning text-dark";
                    } elseif ($nota == 6) {
                        $calificacion = "Bien";
                        $colorBarra = "bg-info text-dark";
                    } elseif ($nota == 7 || $nota == 8) {
                        $calificacion = "Notable";
                        $colorBarra = "bg-primary";
                    } elseif ($nota == 9 || $nota == 10) {
                        $calificacion = "Sobresaliente";
                        $colorBarra = "bg-success";
                    } else {
                        $calificacion = "Error: La nota debe estar entre 1 y 10";
                    }

                    $porcentaje = ($nota >= 1 && $nota <= 10) ? $nota * 10 : 0;
                    ?>

                    <p class="mb-1">La nota introducida es: <strong><?= $nota ?></strong></p>
                    <p class="fs-4 mb-3">Tu calificación es: <strong><?= $calificacion ?></strong></p>

                    <!-- Salida gráfica con Progress Bar de Bootstrap 5 -->
                    <div class="progress" role="progressbar" style="height: 28px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated <?= $colorBarra ?> fw-bold"
                            style="width: <?= $porcentaje ?>%">
                            <?= $nota ?> / 10 (<?= $porcentaje ?>%)
                        </div>
                    </div>

                <?php } else { ?>
                    <div class="alert alert-warning mb-0">No se recibió ninguna nota.</div>
                <?php } ?>

                <a href="ejercicio14a.html" class="btn btn-primary w-100 mt-4">Introducir otra nota</a>
            </div>
        </div>
    </div>

</body>
</html>