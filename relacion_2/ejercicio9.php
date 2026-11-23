<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 9 - Pablo González González</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary">

    <div class="container my-5" style="max-width: 550px;">
        <div class="card shadow border-0 rounded-4">
            <div class="card-header bg-dark text-white text-center py-3 rounded-top-4">
                <h2 class="h4 mb-0 fw-bold">Calculadora Todo-en-Uno (PHP 8 match)</h2>
            </div>

            <div class="card-body p-4">
                <!-- Cambia method="POST" por method="GET" para experimentar con $_GET y $_POST -->
                <form action="" method="POST">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="num1" class="form-label fw-semibold">Número 1</label>
                            <input type="number" step="any" class="form-control" id="num1" name="num1" 
                                   value="<?= htmlspecialchars($_REQUEST['num1'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="num2" class="form-label fw-semibold">Número 2</label>
                            <input type="number" step="any" class="form-control" id="num2" name="num2" 
                                   value="<?= htmlspecialchars($_REQUEST['num2'] ?? '') ?>" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="operador" class="form-label fw-semibold">Operador</label>
                        <select class="form-select" id="operador" name="operador" required>
                            <option value="+" <?= (($_REQUEST['operador'] ?? '+') === '+') ? 'selected' : '' ?>>Suma (+)</option>
                            <option value="-" <?= (($_REQUEST['operador'] ?? '') === '-') ? 'selected' : '' ?>>Resta (-)</option>
                            <option value="*" <?= (($_REQUEST['operador'] ?? '') === '*') ? 'selected' : '' ?>>Multiplicación (*)</option>
                            <option value="/" <?= (($_REQUEST['operador'] ?? '') === '/') ? 'selected' : '' ?>>División (/)</option>
                            <option value="%" <?= (($_REQUEST['operador'] ?? '') === '%') ? 'selected' : '' ?>>Módulo (%)</option>
                        </select>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary fw-bold">Calcular</button>
                        <a href="index.html" class="btn btn-outline-secondary btn-sm">Volver al índice</a>
                    </div>
                </form>

                <?php
                // Controlamos si entramos por envío de formulario (POST o GET con datos)
                if ($_SERVER['REQUEST_METHOD'] === 'POST' || ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['num1'], $_GET['num2']))) {
                    
                    $datos = ($_SERVER['REQUEST_METHOD'] === 'POST') ? $_POST : $_GET;
                    $num1 = (float)$datos['num1'];
                    $num2 = (float)$datos['num2'];
                    $operador = $datos['operador'];

                    // Instrucción match (PHP 8+): evalúa y devuelve directamente un valor con comparación estricta (===)
                    $resultado = match ($operador) {
                        '+' => $num1 + $num2,
                        '-' => $num1 - $num2,
                        '*' => $num1 * $num2,
                        '/' => ($num2 == 0) ? "Error: División por cero" : $num1 / $num2,
                        '%' => ($num2 == 0) ? "Error: Módulo por cero" : (int)$num1 % (int)$num2,
                        default => "Operador no válido"
                    };

                    echo '<hr class="my-4">';
                    if (is_string($resultado)) {
                        echo '<div class="alert alert-danger mb-0"><strong>' . $resultado . '</strong></div>';
                    } else {
                        echo '<div class="alert alert-success text-center mb-0 fs-5">';
                        echo "$num1 $operador $num2 = <strong>$resultado</strong>";
                        echo '</div>';
                    }
                }
                ?>
            </div>
        </div>
    </div>

</body>
</html>