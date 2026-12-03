<!--
20- Validación y saneamiento de formularios en PHP utilizando filter_var()
(filtros de saneamiento y validación: texto, email, edad entera en rango y URL).
-->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 20</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 650px;">
        <div class="card shadow-sm p-4">
            <h2 class="mb-4">Registro y Validación de Datos</h2>

            <!-- novalidate desactiva los globos del navegador para probar nuestra validación PHP -->
            <form method="POST" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" novalidate class="mb-4">
                
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre (solo letras y espacios):</label>
                    <input type="text" class="form-control" id="nombre" name="nombre"
                        value="<?= isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : '' ?>">
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Correo electrónico:</label>
                    <input type="email" class="form-control" id="email" name="email"
                        value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                </div>

                <div class="mb-3">
                    <label for="edad" class="form-label">Edad (entero entre 18 y 99):</label>
                    <input type="number" class="form-control" id="edad" name="edad"
                        value="<?= isset($_POST['edad']) ? htmlspecialchars($_POST['edad']) : '' ?>">
                </div>

                <div class="mb-3">
                    <label for="web" class="form-label">Página web personal (URL):</label>
                    <input type="url" class="form-control" id="web" name="web" placeholder="https://ejemplo.com"
                        value="<?= isset($_POST['web']) ? htmlspecialchars($_POST['web']) : '' ?>">
                </div>

                <button type="submit" class="btn btn-primary w-100">Validar formulario</button>
            </form>

            <?php
            // Comprobamos si el formulario se ha enviado por POST
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                // Array donde iremos acumulando los mensajes de fallo
                $errores = [];

                // --- 1. VALIDAR NOMBRE ---
                $nombre = trim($_POST['nombre'] ?? '');
                if (empty($nombre)) {
                    $errores[] = "El campo Nombre es obligatorio.";
                } elseif (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/', $nombre)) {
                    $errores[] = "El Nombre solo puede contener letras y espacios.";
                }

                // --- 2. SANEAR Y VALIDAR EMAIL ---
                $emailSaneado = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
                if (empty($emailSaneado)) {
                    $errores[] = "El correo electrónico es obligatorio.";
                } elseif (!filter_var($emailSaneado, FILTER_VALIDATE_EMAIL)) {
                    $errores[] = "El formato del correo electrónico no es válido.";
                }

                // --- 3. VALIDAR EDAD (Entero con rango mínimo y máximo) ---
                $edadRaw = trim($_POST['edad'] ?? '');
                $opcionesEdad = [
                    'options' => [
                        'min_range' => 18,
                        'max_range' => 99
                    ]
                ];
                if ($edadRaw === '') {
                    $errores[] = "La edad es obligatoria.";
                } elseif (filter_var($edadRaw, FILTER_VALIDATE_INT, $opcionesEdad) === false) {
                    $errores[] = "La edad debe ser un número entero entre 18 y 99.";
                } else {
                    $edad = (int)$edadRaw;
                }

                // --- 4. SANEAR Y VALIDAR URL ---
                $webSaneada = filter_var(trim($_POST['web'] ?? ''), FILTER_SANITIZE_URL);
                if (empty($webSaneada)) {
                    $errores[] = "La URL es obligatoria.";
                } elseif (!filter_var($webSaneada, FILTER_VALIDATE_URL)) {
                    $errores[] = "La URL introducida no es válida (incluye https://).";
                }

                // --- MOSTRAR RESULTADO FINAL ---
                if (!empty($errores)) {
                    ?>
                    <div class="alert alert-danger mb-0">
                        <strong>Se han encontrado los siguientes errores:</strong>
                        <ul class="mb-0 mt-2">
                            <?php foreach ($errores as $error) { ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php } ?>
                        </ul>
                    </div>
                <?php } else { ?>
                    <div class="alert alert-success mb-0">
                        <strong>¡Datos validados correctamente!</strong>
                        <ul class="mb-0 mt-2">
                            <li><strong>Nombre:</strong> <?= htmlspecialchars($nombre) ?></li>
                            <li><strong>Email:</strong> <?= htmlspecialchars($emailSaneado) ?></li>
                            <li><strong>Edad:</strong> <?= $edad ?> años</li>
                            <li><strong>Web:</strong> <?= htmlspecialchars($webSaneada) ?></li>
                        </ul>
                    </div>
                <?php }
            }
            ?>
        </div>
    </div>
</body>
</html>