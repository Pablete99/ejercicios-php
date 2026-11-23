<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 12B - Pablo González González</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary">

    <div class="container my-5" style="max-width: 600px;">
        <div class="card shadow border-0 rounded-4">
            <div class="card-header bg-dark text-white text-center py-3 rounded-top-4">
                <h2 class="h4 mb-0 fw-bold">Desglose de Notas</h2>
            </div>

            <div class="card-body p-4">
                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nombre'], $_POST['correo'])) {
                    $nombre = htmlspecialchars(trim($_POST['nombre']));
                    $correo = htmlspecialchars(trim($_POST['correo']));

                    // 1. Array asociativo con la rúbrica exacta de tu Ejercicio 8 Relación 1
                    $rubrica = [
                        "inicial" => 0.10,
                        "primera" => 0.20,
                        "segunda" => 0.30,
                        "tercera" => 0.40
                    ];

                    // 2. Array asociativo PARALELO con las notas recibidas del formulario
                    $notas = [
                        "inicial" => (float)$_POST['inicial'],
                        "primera" => (float)$_POST['primera'],
                        "segunda" => (float)$_POST['segunda'],
                        "tercera" => (float)$_POST['tercera']
                    ];

                    $notaFinal = 0;
                    ?>

                    <div class="mb-3">
                        <h5 class="fw-bold mb-0"><?= $nombre ?></h5>
                        <small class="text-muted"><?= $correo ?></small>
                    </div>

                    <ul class="list-group mb-4">
                        <?php foreach ($rubrica as $fase => $peso):
                            $notaDeEstaFase = $notas[$fase];
                            $valorPonderado = $notaDeEstaFase * $peso;
                            $notaFinal += $valorPonderado;
                        ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>En la fase <strong class="text-capitalize"><?= $fase ?></strong> sacó un <strong><?= $notaDeEstaFase ?></strong></span>
                                <span class="badge bg-primary rounded-pill">Aporta <?= number_format($valorPonderado, 2) ?> pts</span>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="alert <?= ($notaFinal >= 5) ? 'alert-success' : 'alert-danger' ?> text-center mb-0 fs-5">
                        La nota final de <strong><?= $nombre ?></strong> es: <strong><?= number_format($notaFinal, 2) ?></strong>
                    </div>

                <?php } else { ?>
                    <div class="alert alert-warning mb-0">Faltan datos del formulario.</div>
                <?php } ?>

                <a href="ejercicio12a.html" class="btn btn-primary w-100 mt-4">Evaluar a otra persona</a>
            </div>
        </div>
    </div>

</body>
</html>