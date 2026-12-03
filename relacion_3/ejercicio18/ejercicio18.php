<!--
18- Carta de platos y generador de n menús sugerencia en cards de Bootstrap (sin imagen).
-->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 18</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-sm p-4 mb-4" style="max-width: 500px; margin: auto;">
            <h2 class="mb-3 text-center">Generador de Menús</h2>

            <form method="POST" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
                <div class="mb-3">
                    <label for="cantidad" class="form-label">¿Cuántos menús quieres generar (n)?</label>
                    <input type="number" min="1" max="20" class="form-control" id="cantidad" name="cantidad" required
                        value="<?= isset($_POST['cantidad']) ? htmlspecialchars($_POST['cantidad']) : '3' ?>">
                </div>
                <button type="submit" class="btn btn-primary w-100">Generar menús</button>
            </form>
        </div>

        <?php
        $menu = [
            'entrante' => array('Ensalada César', 'Hummus', 'Boquerones al natural'),
            'primero'  => array('Gazpachuelo', 'Salmorejo', 'Ajo Blanco'),
            'segundo'  => array('Fritura Malagueña', 'Conejo al ajillo', 'Pisto con huevo'),
            'postre'   => array('Helado 3 sabores', 'Flan', 'Tarta de Queso')
        ];

        if (isset($_POST['cantidad'])) {
            $n = (int)$_POST['cantidad'];
            ?>

            <div class="row">
                <?php
                // BUCLE 1 (Exterior): Se repite n veces (fabrica n tarjetas de menú)
                for ($i = 1; $i <= $n; $i++) {
                ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-header bg-primary text-white fw-bold">
                                Menú Sugerencia #<?= $i ?>
                            </div>
                            <ul class="list-group list-group-flush">
                                <?php
                                // BUCLE 2 (Interior): Rellena los 4 platos de ESTA tarjeta
                                foreach ($menu as $categoria => $platos) {
                                    $posicionAzar = array_rand($platos);
                                    $platoElegido = $platos[$posicionAzar];
                                ?>
                                    <li class="list-group-item">
                                        <strong><?= ucfirst($categoria) ?>:</strong> <?= htmlspecialchars($platoElegido) ?>
                                    </li>
                                <?php } ?>
                            </ul>
                        </div>
                    </div>
                <?php } ?>
            </div>

        <?php } ?>
    </div>
</body>
</html>