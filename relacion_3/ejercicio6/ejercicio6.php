<!--
6- Como todos los lenguajes de alto nivel, PHP tiene una librería matemática.
Consultala en PHP Math Functions.
Haz un programa de PHP que, a partir de un número de tiradas elevado que se
introducirá mediante formulario, simule los lanzamientos de un dado
equiprobable y de otro trucado (el 6 debe ser 3 veces más probable que los
demás resultados). Contará las frecuencias tanto del dado correcto como del
dado trucado, y las visualizará. Todo en un mismo archivo PHP
-->

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 6</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="card-title mb-4">Lanzamientos dados equiprobable y dado trucado</h2>
                
                <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="mb-4">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="num1" class="form-label">Introduzca un número de tiradas:</label>
                            <input type="number" class="form-control" id="num1" name="num1" min="1" required 
                                value="<?php echo isset($_POST['num1']) ? htmlspecialchars($_POST['num1']) : '1000'; ?>">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Lanzar dados!</button>
                </form>

                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['num1'])) {
                    $tiradas = (int)$_POST['num1'];

                    if ($tiradas > 0) {
                        // 1. Inicializamos los contadores (frecuencias) de las 6 caras a 0
                        $frecNormal  = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0, 6 => 0];
                        $frecTrucado = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0, 6 => 0];

                        // 2. Bucle que simula tantas tiradas como haya pedido el usuario
                        for ($i = 0; $i < $tiradas; $i++) {
                            // Dado equiprobable: número aleatorio del 1 al 6
                            $dadoNormal = mt_rand(1, 6);
                            $frecNormal[$dadoNormal]++;

                            // Dado trucado: aleatorio del 1 al 8 (si sale 6, 7 u 8 cuenta como 6)
                            $aleatorioTrucado = mt_rand(1, 8);
                            if ($aleatorioTrucado >= 6) {
                                $dadoTrucado = 6;
                            } else {
                                $dadoTrucado = $aleatorioTrucado;
                            }
                            $frecTrucado[$dadoTrucado]++;
                        }
                        ?>

                        <h4 class="mb-3">Resultados tras <strong><?= $tiradas ?></strong> tiradas</h4>

                        <table class="table table-bordered table-striped text-center align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>Cara del dado</th>
                                    <th>Dado Equiprobable (veces / %)</th>
                                    <th>Dado Trucado (veces / %)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php for ($cara = 1; $cara <= 6; $cara++): 
                                    $porcNormal  = ($frecNormal[$cara] / $tiradas) * 100;
                                    $porcTrucado = ($frecTrucado[$cara] / $tiradas) * 100;
                                ?>
                                    <tr class="<?= ($cara === 6) ? 'table-warning fw-bold' : '' ?>">
                                        <td>Cara <?= $cara ?></td>
                                        <td>
                                            <?= $frecNormal[$cara] ?> veces 
                                            <span class="badge bg-secondary"><?= number_format($porcNormal, 2) ?>%</span>
                                        </td>
                                        <td>
                                            <?= $frecTrucado[$cara] ?> veces 
                                            <span class="badge <?= ($cara === 6) ? 'bg-danger' : 'bg-primary' ?>">
                                                <?= number_format($porcTrucado, 2) ?>%
                                            </span>
                                        </td>
                                    </tr>
                                <?php endfor; ?>
                            </tbody>
                        </table>

                    <?php } else { ?>
                        <div class="alert alert-danger">Introduce un número mayor que 0.</div>
                    <?php }
                }
                ?>
            </div>
        </div>
    </div>
</body>
</html>