<!--
14- Programa con funciones anónimas para calcular longitud de circunferencia,
área de círculo y volumen de esfera a partir de un radio positivo real.
-->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 14</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow-sm p-4">
            <h2 class="mb-4">Cálculos geométricos (Funciones Anónimas)</h2>

            <!-- step="any" permite introducir decimales (números reales) y min="0.01" exige que sea positivo -->
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="mb-4">
                <div class="mb-3">
                    <label for="radio" class="form-label">Introduzca el radio (positivo):</label>
                    <input type="number" step="any" min="0.01" class="form-control" id="radio" name="radio" required
                        value="<?php echo isset($_POST['radio']) ? htmlspecialchars($_POST['radio']) : '5'; ?>">
                </div>
                <button type="submit" class="btn btn-primary">Calcular</button>
            </form>

            <?php
            // 1. Declaramos las funciones anónimas guardándolas en variables
            // ¡Ojo! Llevan punto y coma (;) al final porque son asignaciones de variables
            $circunferencia = function ($r) {
                return 2 * M_PI * $r;
            };

            $circulo = function ($r) {
                return M_PI * ($r ** 2);
            };

            $esfera = function ($r) {
                return (4 / 3) * M_PI * ($r ** 3);
            };

            // 2. Si se envió el formulario, recogemos el radio y llamamos a las variables como funciones
            if (isset($_POST['radio'])) {
                $radio = (float)$_POST['radio'];

                if ($radio > 0) {
                    // Invocamos cada función anónima usando el nombre de su variable
                    $long = $circunferencia($radio);
                    $area = $circulo($radio);
                    $vol  = $esfera($radio);
                    ?>

                    <div class="alert alert-primary">
                        <strong>Longitud de la circunferencia:</strong> <?= number_format($long, 2) ?>
                    </div>
                    <div class="alert alert-success">
                        <strong>Área del círculo:</strong> <?= number_format($area, 2) ?>
                    </div>
                    <div class="alert alert-info mb-0">
                        <strong>Volumen de la esfera:</strong> <?= number_format($vol, 2) ?>
                    </div>

                <?php } else { ?>
                    <div class="alert alert-danger mb-0">El radio debe ser un número positivo mayor que 0.</div>
                <?php }
            }
            ?>
        </div>
    </div>
</body>
</html>