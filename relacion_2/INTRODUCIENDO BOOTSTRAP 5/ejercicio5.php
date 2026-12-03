<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 5 BS5 - Pablo González González</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary">

    <div class="container my-5" style="max-width: 850px;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 fw-bold text-primary mb-0">Temperaturas Semanales y Componentes BS5</h1>
            <a href="index.html" class="btn btn-outline-secondary btn-sm">Volver al índice</a>
        </div>

        <?php
        define('TEMPERATURAS', [
            'Lunes'     => 22.5,
            'Martes'    => 24.0,
            'Miércoles' => 21.8,
            'Jueves'    => 25.3,
            'Viernes'   => 26.1,
            'Sábado'    => 27.5,
            'Domingo'   => 23.0
        ]);

        $sumaTemperaturas = array_sum(TEMPERATURAS);
        $media = $sumaTemperaturas / count(TEMPERATURAS);
        ?>

        <!-- Tabla formateada con Bootstrap 5 -->
        <div class="card shadow-sm border-0 mb-5 rounded-3 overflow-hidden">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-3">
                <span class="fw-semibold">Registro Meteorológico</span>
                <span class="badge bg-info text-dark fs-6">Media: <?= number_format($media, 2) ?> ºC</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-primary">
                            <tr>
                                <th class="ps-4">Día de la semana</th>
                                <th>Temp. Máxima</th>
                                <th>Sensación térmica</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (TEMPERATURAS as $dia => $temp): ?>
                                <tr>
                                    <td class="ps-4 fw-semibold"><?= $dia ?></td>
                                    <td><?= number_format($temp, 1) ?> ºC</td>
                                    <td>
                                        <?php if ($temp >= 25): ?>
                                            <span class="badge text-bg-danger">Caluroso</span>
                                        <?php else: ?>
                                            <span class="badge text-bg-success">Agradable</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ZONA DE PRUEBA DE COMPONENTES BOOTSTRAP 5 -->
        <h3 class="h5 fw-bold text-secondary border-bottom pb-2 mb-3">
            Componentes de prueba (Buttons, Spinners, Lists...)
        </h3>

        <div class="row g-4">
            <!-- 1. Buttons -->
            <div class="col-md-6">
                <div class="p-3 bg-white rounded-3 shadow-sm h-100">
                    <h6 class="fw-bold mb-3">1. Botones (Buttons)</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="btn btn-primary btn-sm">Primario</button>
                        <button type="button" class="btn btn-outline-success btn-sm">Outline Éxito</button>
                        <button type="button" class="btn btn-warning btn-sm">Aviso</button>
                        <button type="button" class="btn btn-danger btn-sm" disabled>Deshabilitado</button>
                    </div>
                </div>
            </div>

            <!-- 2. Spinners -->
            <div class="col-md-6">
                <div class="p-3 bg-white rounded-3 shadow-sm h-100">
                    <h6 class="fw-bold mb-3">2. Indicadores de carga (Spinners)</h6>
                    <div class="d-flex align-items-center gap-3">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Cargando...</span>
                        </div>
                        <div class="spinner-grow text-success" role="status">
                            <span class="visually-hidden">Cargando...</span>
                        </div>
                        <button class="btn btn-dark btn-sm" type="button" disabled>
                            <span class="spinner-border spinner-border-sm" aria-hidden="true"></span>
                            Actualizando...
                        </button>
                    </div>
                </div>
            </div>

            <!-- 3. Lists y Progress Bar -->
            <div class="col-12">
                <div class="p-3 bg-white rounded-3 shadow-sm">
                    <h6 class="fw-bold mb-3">3. Lista Horizontal (list-group-horizontal) y Barra de Progreso</h6>
                    <ul class="list-group list-group-horizontal-sm mb-3">
                        <li class="list-group-item flex-fill">Mínima: <strong><?= min(TEMPERATURAS) ?> ºC</strong></li>
                        <li class="list-group-item flex-fill">Media: <strong><?= number_format($media, 1) ?> ºC</strong></li>
                        <li class="list-group-item flex-fill">Máxima: <strong><?= max(TEMPERATURAS) ?> ºC</strong></li>
                    </ul>
                    <div class="progress" role="progressbar" style="height: 22px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-info text-dark fw-bold" style="width: 75%">
                            75% de días soleados
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>