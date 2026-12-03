<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 19B - Pablo González González</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary">

    <div class="container my-5" style="max-width: 500px;">
        <div class="card shadow border-0 rounded-4">
            <div class="card-header bg-dark text-white text-center py-3 rounded-top-4">
                <h2 class="h4 mb-0 fw-bold">Resultado de Conversión</h2>
            </div>

            <div class="card-body p-4 text-center">
                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['numero'], $_POST['base'])) {
                    $numero = (int)$_POST['numero'];
                    $base = (int)$_POST['base'];
                    $temporal = $numero;
                    $resultados = [];

                    if ($numero >= 0 && ($base == 2 || $base == 8 || $base == 16)) {
                        if ($numero == 0) {
                            array_push($resultados, "0");
                        } else {
                            while ($temporal > 0) {
                                $resto = $temporal % $base;

                                // Uso de match en lugar de switch (como en tu Ej. 20 Relación 1)
                                $caracter = match ($resto) {
                                    10 => "A",
                                    11 => "B",
                                    12 => "C",
                                    13 => "D",
                                    14 => "E",
                                    15 => "F",
                                    default => (string)$resto
                                };

                                array_push($resultados, $caracter);
                                $temporal = intdiv($temporal, $base);
                            }
                        }

                        $resultados = array_reverse($resultados);
                        $texto_final = implode("", $resultados);

                        echo '<div class="alert alert-success fs-5 mb-0">';
                        echo "El número $numero en base $base es: <strong>$texto_final</strong>";
                        echo '</div>';
                    } else {
                        echo '<div class="alert alert-danger mb-0">Datos inválidos. Número >= 0 y base debe ser 2, 8 o 16.</div>';
                    }
                } else {
                    echo '<div class="alert alert-warning mb-0">Faltan datos del formulario.</div>';
                }
                ?>

                <a href="ejercicio19a.html" class="btn btn-primary w-100 mt-4">Volver al conversor</a>
            </div>
        </div>
    </div>

</body>
</html>