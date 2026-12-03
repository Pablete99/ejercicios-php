<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 10 Resultado - Pablo González González</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary">

    <div class="container my-5" style="max-width: 500px;">
        <div class="card shadow border-0 rounded-4">
            <div class="card-header bg-dark text-white text-center py-3 rounded-top-4">
                <h2 class="h4 mb-0 fw-bold">Resultado del Cálculo</h2>
            </div>

            <div class="card-body p-4 text-center">
                <?php
                // Comprobamos que se haya accedido enviando los datos del formulario
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['num1'], $_POST['num2'], $_POST['operador'])) {
                    $num1 = (float)$_POST['num1'];
                    $num2 = (float)$_POST['num2'];
                    $operador = $_POST['operador'];

                    $resultado = match ($operador) {
                        '+' => $num1 + $num2,
                        '-' => $num1 - $num2,
                        '*' => $num1 * $num2,
                        '/' => ($num2 == 0) ? "No se puede dividir entre cero." : $num1 / $num2,
                        '%' => ($num2 == 0) ? "No se puede calcular módulo por cero." : (int)$num1 % (int)$num2,
                        default => "Operador desconocido."
                    };

                    if (is_string($resultado)) {
                        echo '<div class="alert alert-danger"><strong>Error:</strong> ' . $resultado . '</div>';
                    } else {
                        echo '<div class="alert alert-success fs-4">';
                        echo "$num1 $operador $num2 = <strong>$resultado</strong>";
                        echo '</div>';
                    }
                } else {
                    echo '<div class="alert alert-warning">No se han recibido datos desde el formulario.</div>';
                }
                ?>

                <a href="ejercicio10.html" class="btn btn-primary mt-3 w-100">Hacer otro cálculo</a>
            </div>
        </div>
    </div>

</body>
</html><!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 10B - Pablo González González</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary">

    <div class="container my-5" style="max-width: 500px;">
        <div class="card shadow border-0 rounded-4">
            <div class="card-header bg-dark text-white text-center py-3 rounded-top-4">
                <h2 class="h4 mb-0 fw-bold">Resultado del Cálculo</h2>
            </div>

            <div class="card-body p-4 text-center">
                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['num1'], $_POST['num2'], $_POST['operador'])) {
                    $numero1 = (float)$_POST['num1'];
                    $numero2 = (float)$_POST['num2'];
                    $operador = $_POST['operador'];

                    $resultado = match ($operador) {
                        '+' => $numero1 + $numero2,
                        '-' => $numero1 - $numero2,
                        '*' => $numero1 * $numero2,
                        '/' => ($numero2 == 0) ? "Error: No se puede dividir entre cero." : $numero1 / $numero2,
                        '%' => ($numero2 == 0) ? "Error: No se puede calcular el módulo de cero." : (int)$numero1 % (int)$numero2,
                        default => "Operador no válido"
                    };

                    if (is_string($resultado)) {
                        echo '<div class="alert alert-danger mb-0"><strong>' . $resultado . '</strong></div>';
                    } else {
                        echo '<div class="alert alert-success fs-4 mb-0">';
                        echo "$numero1 $operador $numero2 = <strong>$resultado</strong>";
                        echo '</div>';
                    }
                } else {
                    echo '<div class="alert alert-warning mb-0">Acceso no válido. Envía primero el formulario.</div>';
                }
                ?>

                <a href="ejercicio10a.html" class="btn btn-primary w-100 mt-4">Volver al formulario</a>
            </div>
        </div>
    </div>

</body>
</html>