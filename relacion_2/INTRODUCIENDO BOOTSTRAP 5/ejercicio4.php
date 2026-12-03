<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 4 BS5 - Pablo González González</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container my-5" style="max-width: 800px;">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-primary text-white p-4 rounded-top-4 d-flex justify-content-between align-items-center">
                <h2 class="h4 mb-0 fw-bold">Array constante: Días de la semana</h2>
                <a href="index.html" class="btn btn-light btn-sm fw-semibold">Volver al índice</a>
            </div>

            <div class="card-body p-4">
                <?php
                // Declaramos el array constante con los días de la semana
                define('DIAS_SEMANA', [
                    'Lunes',
                    'Martes',
                    'Miércoles',
                    'Jueves',
                    'Viernes',
                    'Sábado',
                    'Domingo'
                ]);

                $totalDias = count(DIAS_SEMANA);

                // 1. Primer día de la semana usando componente Alert
                echo '<div class="alert alert-info" role="alert">';
                echo 'El primer día de la semana es: <strong class="fs-5">' . DIAS_SEMANA[0] . '</strong>';
                echo '</div>';

                // 2. Días secuenciales en una línea usando Badges
                echo '<h5 class="mt-4 mb-3 fw-bold text-secondary">1. Días secuenciales (con Badges):</h5>';
                echo '<div class="d-flex flex-wrap gap-2 mb-4">';
                for ($i = 0; $i < $totalDias; $i++) {
                    echo '<span class="badge text-bg-dark fs-6 px-3 py-2">' . DIAS_SEMANA[$i] . '</span>';
                }
                echo '</div>';

                // 3. Lista numerada clásica con Bootstrap (list-group-numbered)
                echo '<h5 class="mt-4 mb-3 fw-bold text-secondary">2. Lista numerada básica (list-group-numbered):</h5>';
                echo '<ol class="list-group list-group-numbered mb-4">';
                for ($i = 0; $i < $totalDias; $i++) {
                    // Destacamos sábado y domingo con color amarillo suave
                    $claseExtra = ($i >= 5) ? 'list-group-item-warning fw-semibold' : '';
                    echo '<li class="list-group-item ' . $claseExtra . '">' . DIAS_SEMANA[$i] . '</li>';
                }
                echo '</ol>';

                // 4. Experimento: Lista numerada enriquecida con subtítulos y badges
                echo '<h5 class="mt-4 mb-3 fw-bold text-secondary">3. Lista numerada avanzada (con detalles):</h5>';
                echo '<ol class="list-group list-group-numbered">';
                for ($i = 0; $i < $totalDias; $i++) {
                    $tipo = ($i < 5) ? 'Día laborable' : 'Fin de semana';
                    $badgeColor = ($i < 5) ? 'bg-primary' : 'bg-success';

                    echo '<li class="list-group-item d-flex justify-content-between align-items-start">';
                    echo '  <div class="ms-2 me-auto">';
                    echo '      <div class="fw-bold">' . DIAS_SEMANA[$i] . '</div>';
                    echo '      <small class="text-muted">Posición en el array: [' . $i . ']</small>';
                    echo '  </div>';
                    echo '  <span class="badge ' . $badgeColor . ' rounded-pill">' . $tipo . '</span>';
                    echo '</li>';
                }
                echo '</ol>';
                ?>
            </div>
        </div>
    </div>

</body>
</html><!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 4 BS5 - Pablo González González</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container my-5" style="max-width: 800px;">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-primary text-white p-4 rounded-top-4 d-flex justify-content-between align-items-center">
                <h2 class="h4 mb-0 fw-bold">Array constante: Días de la semana</h2>
                <a href="index.html" class="btn btn-light btn-sm fw-semibold">Volver al índice</a>
            </div>

            <div class="card-body p-4">
                <?php
                // Declaramos el array constante con los días de la semana
                define('DIAS_SEMANA', [
                    'Lunes',
                    'Martes',
                    'Miércoles',
                    'Jueves',
                    'Viernes',
                    'Sábado',
                    'Domingo'
                ]);

                $totalDias = count(DIAS_SEMANA);

                // 1. Primer día de la semana usando componente Alert
                echo '<div class="alert alert-info" role="alert">';
                echo 'El primer día de la semana es: <strong class="fs-5">' . DIAS_SEMANA[0] . '</strong>';
                echo '</div>';

                // 2. Días secuenciales en una línea usando Badges
                echo '<h5 class="mt-4 mb-3 fw-bold text-secondary">1. Días secuenciales (con Badges):</h5>';
                echo '<div class="d-flex flex-wrap gap-2 mb-4">';
                for ($i = 0; $i < $totalDias; $i++) {
                    echo '<span class="badge text-bg-dark fs-6 px-3 py-2">' . DIAS_SEMANA[$i] . '</span>';
                }
                echo '</div>';

                // 3. Lista numerada clásica con Bootstrap (list-group-numbered)
                echo '<h5 class="mt-4 mb-3 fw-bold text-secondary">2. Lista numerada básica (list-group-numbered):</h5>';
                echo '<ol class="list-group list-group-numbered mb-4">';
                for ($i = 0; $i < $totalDias; $i++) {
                    // Destacamos sábado y domingo con color amarillo suave
                    $claseExtra = ($i >= 5) ? 'list-group-item-warning fw-semibold' : '';
                    echo '<li class="list-group-item ' . $claseExtra . '">' . DIAS_SEMANA[$i] . '</li>';
                }
                echo '</ol>';

                // 4. Experimento: Lista numerada enriquecida con subtítulos y badges
                echo '<h5 class="mt-4 mb-3 fw-bold text-secondary">3. Lista numerada avanzada (con detalles):</h5>';
                echo '<ol class="list-group list-group-numbered">';
                for ($i = 0; $i < $totalDias; $i++) {
                    $tipo = ($i < 5) ? 'Día laborable' : 'Fin de semana';
                    $badgeColor = ($i < 5) ? 'bg-primary' : 'bg-success';

                    echo '<li class="list-group-item d-flex justify-content-between align-items-start">';
                    echo '  <div class="ms-2 me-auto">';
                    echo '      <div class="fw-bold">' . DIAS_SEMANA[$i] . '</div>';
                    echo '      <small class="text-muted">Posición en el array: [' . $i . ']</small>';
                    echo '  </div>';
                    echo '  <span class="badge ' . $badgeColor . ' rounded-pill">' . $tipo . '</span>';
                    echo '</li>';
                }
                echo '</ol>';
                ?>
            </div>
        </div>
    </div>

</body>
</html>