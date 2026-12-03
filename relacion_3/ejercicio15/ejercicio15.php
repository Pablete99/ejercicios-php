<!--
15- Investiga qué son las funciones arrow (flecha) en PHP e intenta redefinir
las anteriores para que lo sean. Establece paralelismos entre switch y match
(aunque en este caso, no son funciones sino estructuras de control, OJO)
-->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 15</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 750px;">
        <div class="card shadow-sm p-4">
            <h2 class="mb-4">Funciones Flecha (Arrow) y Switch vs Match</h2>

            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="mb-4">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="radio" class="form-label">Radio (para funciones flecha):</label>
                        <input type="number" step="any" min="0.01" class="form-control" id="radio" name="radio" required
                        value="<?php echo isset($_POST['radio']) ? htmlspecialchars($_POST['radio']) : '5'; ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="nota" class="form-label">Nota entera 0-10 (para switch/match):</label>
                        <input type="number" min="0" max="10" class="form-control" id="nota" name="nota" required
                        value="<?php echo isset($_POST['nota']) ? htmlspecialchars($_POST['nota']) : '8'; ?>">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Probar ejercicio</button>
            </form>

            <?php
            $circunferencia = fn($r) => 2 * M_PI * $r;
            $circulo        = fn($r) => M_PI * ($r ** 2);
            $esfera         = fn($r) => (4 / 3) * M_PI * ($r ** 3);

            if (isset($_POST['radio'], $_POST['nota'])) {
                $radio = (float)$_POST['radio'];
                $nota  = (int)$_POST['nota'];

                if ($radio > 0) {
                    // Se llaman exactamente igual que las anónimas normales
                    $long = $circunferencia($radio);
                    $area = $circulo($radio);
                    $vol  = $esfera($radio);
                    ?>

                    <h5 class="mt-2">1. Resultados con Funciones Flecha (<code>fn</code>)</h5>
                    <div class="alert alert-primary">
                        <strong>Longitud circunferencia:</strong> <?= number_format($long, 2) ?> |
                        <strong>Área círculo:</strong> <?= number_format($area, 2) ?> |
                        <strong>Volumen esfera:</strong> <?= number_format($vol, 2) ?>
                    </div>

                <?php }

                // A) Con SWITCH (clásico): requiere "break" y usa comparación débil (==)
                $textoSwitch = "";
                switch ($nota) {
                    case 5:
                        $textoSwitch = "Aprobado";
                        break;
                    case 6:
                        $textoSwitch = "Bien";
                        break;
                    case 7:
                    case 8:
                        $textoSwitch = "Notable";
                        break;
                    case 9:
                    case 10:
                        $textoSwitch = "Sobresaliente";
                        break;
                    default:
                        $textoSwitch = "Suspenso";
                        break;
                }

                // B) Con MATCH (PHP 8+): devuelve un valor directo, NO usa "break",
                // agrupa casos con comas y usa comparación estricta (===)
                $textoMatch = match ($nota) {
                    5       => "Aprobado",
                    6       => "Bien",
                    7, 8    => "Notable",
                    9, 10   => "Sobresaliente",
                    default => "Suspenso",
                };
                ?>

                <h5 class="mt-3">2. Comparación <code>switch</code> vs <code>match</code> (Nota: <?= $nota ?>)</h5>
                <div class="alert alert-success">
                    <strong>Resultado con <code>switch</code>:</strong> <?= $textoSwitch ?>
                </div>
                <div class="alert alert-info mb-0">
                    <strong>Resultado con <code>match</code>:</strong> <?= $textoMatch ?>
                </div>

            <?php } ?>
        </div>
    </div>
</body>
</html>
