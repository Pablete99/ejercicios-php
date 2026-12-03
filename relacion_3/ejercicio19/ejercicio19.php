<!--
19- Versión del generador de menús donde la 3ª opción de cada tipo de plato tiene
el doble de probabilidad y se muestra la imagen del primer plato elegido al azar
(guardada en subcarpeta img y mapeada en un array asociativo de 3 valores).
-->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 19</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-sm p-4 mb-4" style="max-width: 500px; margin: auto;">
            <h2 class="mb-3 text-center">Generador de Menús (con foto)</h2>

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
        // 1. Repetimos la 3ª opción de cada categoría para que tenga el DOBLE de probabilidad (2/4 frente a 1/4)
        $menu = [
            'entrante' => ['Ensalada César', 'Hummus', 'Boquerones al natural', 'Boquerones al natural'],
            'primero'  => ['Gazpachuelo', 'Salmorejo', 'Ajo Blanco', 'Ajo Blanco'],
            'segundo'  => ['Fritura Malagueña', 'Conejo al ajillo', 'Pisto con huevo', 'Pisto con huevo'],
            'postre'   => ['Helado 3 sabores', 'Flan', 'Tarta de Queso', 'Tarta de Queso']
        ];

        // 2. Array asociativo de 3 valores con las rutas en la subcarpeta img/
        $imagenesPrimero = [
            'Gazpachuelo' => 'img/gazpachuelo.jpg',
            'Salmorejo'   => 'img/salmorejo.jpg',
            'Ajo Blanco'  => 'img/ajoblanco.jpg'
        ];

        if (isset($_POST['cantidad'])) {
            $n = (int)$_POST['cantidad'];
            ?>

            <div class="row">
                <?php
                for ($i = 1; $i <= $n; $i++) {
                    // Elegimos primero los 4 platos de esta tarjeta antes de pintarla,
                    // porque la imagen va arriba del todo de la card (<img class="card-img-top">)
                    $menuElegido = [];
                    foreach ($menu as $categoria => $platos) {
                        $posicionAzar = array_rand($platos);
                        $menuElegido[$categoria] = $platos[$posicionAzar];
                    }

                    // Sacamos el nombre del primer plato que ha tocado y buscamos su ruta en $imagenesPrimero
                    $primerPlato = $menuElegido['primero'];
                    $rutaImagen  = $imagenesPrimero[$primerPlato];
                ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <!-- Imagen del primer plato arriba de la tarjeta -->
                            <img src="<?= htmlspecialchars($rutaImagen) ?>"
                                class="card-img-top"
                                alt="<?= htmlspecialchars($primerPlato) ?>"
                                style="height: 200px; object-fit: cover;">

                            <div class="card-header bg-primary text-white fw-bold">
                                Menú Sugerencia #<?= $i ?>
                            </div>

                            <ul class="list-group list-group-flush">
                                <?php foreach ($menuElegido as $categoria => $plato) { ?>
                                    <li class="list-group-item">
                                        <strong><?= ucfirst($categoria) ?>:</strong> <?= htmlspecialchars($plato) ?>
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