<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 8 Calculadora BS5 - Pablo González</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary">

    <div class="container my-5" style="max-width: 550px;">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header bg-dark text-white text-center py-3 rounded-top-4">
                <h2 class="h4 mb-0 fw-bold">Calculadora PHP + Bootstrap 5</h2>
            </div>

            <div class="card-body p-4">
                <!-- Puedes cambiar method="POST" por method="GET" para experimentar -->
                <form action="" method="POST">
                    
                    <div class="row g-3 mb-3">
                        <!-- Número 1 -->
                        <div class="col-md-6">
                            <label for="num1" class="form-label fw-semibold">Número 1</label>
                            <input 
                                type="number" 
                                class="form-control form-control-lg" 
                                name="num1" 
                                id="num1" 
                                placeholder="Ej: 10"
                                value="<?= isset($_REQUEST['num1']) ? htmlspecialchars($_REQUEST['num1']) : '' ?>"
                                required 
                                step="1">
                        </div>

                        <!-- Número 2 -->
                        <div class="col-md-6">
                            <label for="num2" class="form-label fw-semibold">Número 2</label>
                            <input 
                                type="number" 
                                class="form-control form-control-lg" 
                                name="num2" 
                                id="num2" 
                                placeholder="Ej: 5"
                                value="<?= isset($_REQUEST['num2']) ? htmlspecialchars($_REQUEST['num2']) : '' ?>"
                                required 
                                step="1">
                        </div>
                    </div>

                    <!-- Selector de Operador (en BS5 lleva form-select) -->
                    <div class="mb-4">
                        <label for="operador" class="form-label fw-semibold">Operación</label>
                        <select class="form-select form-select-lg" name="operador" id="operador" required>
                            <option value="">Selecciona una operación...</option>
                            <option value="+" <?= (($_REQUEST['operador'] ?? '') === '+') ? 'selected' : '' ?>>Suma (+)</option>
                            <option value="-" <?= (($_REQUEST['operador'] ?? '') === '-') ? 'selected' : '' ?>>Resta (-)</option>
                            <option value="*" <?= (($_REQUEST['operador'] ?? '') === '*') ? 'selected' : '' ?>>Multiplicación (*)</option>
                            <option value="/" <?= (($_REQUEST['operador'] ?? '') === '/') ? 'selected' : '' ?>>División (/)</option>
                            <option value="%" <?= (($_REQUEST['operador'] ?? '') === '%') ? 'selected' : '' ?>>Módulo (%)</option>
                        </select>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg fw-bold">
                            Calcular Resultado
                        </button>
                        <a href="index.html" class="btn btn-outline-secondary btn-sm">
                            ← Volver al índice
                        </a>
                    </div>
                </form>

                <?php
                if (isset($_REQUEST['num1']) && isset($_REQUEST['num2']) && isset($_REQUEST['operador'])) {
                    
                    // Casting a entero en el servidor por seguridad
                    $num1 = (int)$_REQUEST['num1'];
                    $num2 = (int)$_REQUEST['num2'];
                    $operador = $_REQUEST['operador'];
                    $resultado = 0;
                    $mensajeError = "";

                    switch ($operador) {
                        case '+':
                            $resultado = $num1 + $num2;
                            break;
                        case '-':
                            $resultado = $num1 - $num2;
                            break;
                        case '*':
                            $resultado = $num1 * $num2;
                            break;
                        case '/':
                            if ($num2 === 0) {
                                $mensajeError = "No se puede dividir entre cero.";
                            } else {
                                $resultado = $num1 / $num2;
                            }
                            break;
                        case '%':
                            if ($num2 === 0) {
                                $mensajeError = "No se puede calcular el módulo por cero.";
                            } else {
                                $resultado = $num1 % $num2;
                            }
                            break;
                        default:
                            $mensajeError = "Operador no válido.";
                            break;
                    }

                    echo '<hr class="my-4">';

                    if ($mensajeError !== "") {
                        echo '<div class="alert alert-danger mb-0" role="alert">';
                        echo '  <strong>Error:</strong> ' . $mensajeError;
                        echo '</div>';
                    } else {
                        echo '<div class="alert alert-success text-center mb-0" role="alert">';
                        echo '  <span class="text-muted d-block small">Resultado de la operación</span>';
                        echo '  <span class="fs-4 fw-bold">' . "$num1 $operador $num2 = $resultado" . '</span>';
                        echo '</div>';
                    }
                }
                ?>
            </div>
        </div>
    </div>

</body>
</html>