<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 11 Resultado - Pablo González González</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container my-5" style="max-width: 550px;">
        <div class="card shadow border-0 rounded-4">
            <div class="card-header bg-dark text-white text-center py-3 rounded-top-4">
                <h2 class="h4 mb-0 fw-bold">Boletín de Calificación</h2>
            </div>

            <div class="card-body p-4">
                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nota1'], $_POST['nota2'], $_POST['faltas'])) {
                    $nota1 = (float)$_POST['nota1'];
                    $nota2 = (float)$_POST['nota2'];
                    $faltas = (int)$_POST['faltas'];

                    // Misma lógica de la Relación 1: media aritmética menos penalización por faltas (mínimo 0)
                    $mediaBruta = ($nota1 + $nota2) / 2;
                    $penalizacion = $faltas * 0.25;
                    $notaFinal = max(0, $mediaBruta - $penalizacion);

                    $aprobado = $notaFinal >= 5;
                    $claseAlerta = $aprobado ? 'alert-success' : 'alert-danger';
                    $estado = $aprobado ? 'APROBADO' : 'SUSPENSO';
                    ?>

                    <ul class="list-group mb-4">
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Nota 1:</span> <strong><?= number_format($nota1, 2) ?></strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Nota 2:</span> <strong><?= number_format($nota2, 2) ?></strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Faltas (<?= $faltas ?> × 0.25):</span> <strong class="text-danger">-<?= number_format($penalizacion, 2) ?></strong>
                        </li>
                    </ul>

                    <div class="alert <?= $claseAlerta ?> text-center mb-0">
                        <span class="d-block small text-uppercase fw-bold"><?= $estado ?></span>
                        <span class="display-6 fw-bold"><?= number_format($notaFinal, 2) ?></span>
                    </div>

                <?php } else { ?>
                    <div class="alert alert-warning">Acceso no válido. Rellena primero el formulario.</div>
                <?php } ?>

                <a href="ejercicio11.html" class="btn btn-primary w-100 mt-4">Calcular otra nota</a>
            </div>
        </div>
    </div>

</body>
</html><!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 11B - Pablo González González</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container my-5" style="max-width: 550px;">
        <div class="card shadow border-0 rounded-4">
            <div class="card-header bg-dark text-white text-center py-3 rounded-top-4">
                <h2 class="h4 mb-0 fw-bold">Resultado de la Calificación</h2>
            </div>

            <div class="card-body p-4">
                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['v1'], $_POST['v2'], $_POST['v3'], $_POST['faltas'])) {
                    // Mismas variables que en tu Ejercicio 7 de la Relación 1
                    $v1 = (float)$_POST['v1'];
                    $v2 = (float)$_POST['v2'];
                    $v3 = (float)$_POST['v3'];
                    $faltas = (int)$_POST['faltas'];
                    $sinJustificar = $faltas * 0.25;

                    // Realizamos los cálculos de las 3 notas
                    $suma = $v1 + $v2 + $v3;
                    $resultadoNoFinal = $suma / 3;
                    $resultadoFinal = $resultadoNoFinal - $sinJustificar;
                    ?>

                    <ul class="list-group mb-4">
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Media sin penalización:</span> <strong><?= number_format($resultadoNoFinal, 2) ?></strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Penalización por faltas (<?= $faltas ?> × 0.25):</span>
                            <strong class="text-danger">-<?= number_format($sinJustificar, 2) ?></strong>
                        </li>
                    </ul>

                    <?php if ($resultadoFinal >= 5): ?>
                        <div class="alert alert-success text-center mb-0">
                            <p class="mb-1">La nota del alumno es <strong><?= number_format($resultadoFinal, 2) ?></strong></p>
                            <h5 class="fw-bold mb-0">El alumno está aprobado</h5>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-danger text-center mb-0">
                            <p class="mb-1">La nota del alumno es <strong><?= number_format($resultadoFinal, 2) ?></strong></p>
                            <h5 class="fw-bold mb-0">El alumno está suspenso</h5>
                        </div>
                    <?php endif; ?>

                <?php } else { ?>
                    <div class="alert alert-warning mb-0">No se recibieron datos desde el formulario.</div>
                <?php } ?>

                <a href="ejercicio11a.html" class="btn btn-primary w-100 mt-4">Calcular otra nota</a>
            </div>
        </div>
    </div>

</body>
</html>