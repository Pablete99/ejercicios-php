<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 18B - Pablo González González</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container my-5" style="max-width: 500px;">
        <div class="card shadow border-0 rounded-4">
            <div class="card-header bg-dark text-white text-center py-3 rounded-top-4">
                <h2 class="h4 mb-0 fw-bold">Resultado en Binario</h2>
            </div>

            <div class="card-body p-4 text-center">
                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['decimal'])) {
                    // Misma lógica exacta de tu Ejercicio 19 de la Relación 1
                    $decimal = (int)$_POST['decimal'];
                    $temporal = $decimal;
                    $restos = [];

                    if ($decimal >= 0) {
                        if ($decimal == 0) {
                            array_push($restos, 0);
                        } else {
                            while ($temporal > 0) {
                                $modulo = $temporal % 2;
                                array_push($restos, $modulo);
                                $temporal = intdiv($temporal, 2);
                            }
                        }

                        $restos_invertidos = array_reverse($restos);
                        $binario = implode("", $restos_invertidos);

                        echo '<div class="alert alert-success fs-5 mb-0">';
                        echo "El número decimal $decimal en binario es: <strong>$binario</strong>";
                        echo '</div>';
                    } else {
                        echo '<div class="alert alert-danger mb-0">El número no es correcto (debe ser entero y >= 0).</div>';
                    }
                } else {
                    echo '<div class="alert alert-warning mb-0">No se recibió ningún número.</div>';
                }
                ?>

                <a href="ejercicio18a.html" class="btn btn-primary w-100 mt-4">Convertir otro número</a>
            </div>
        </div>
    </div>

</body>
</html>