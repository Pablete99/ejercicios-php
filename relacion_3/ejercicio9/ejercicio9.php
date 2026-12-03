<!--
9- Haz un programa PHP que pida un texto por formulario y a continuación
extraiga y muestre la palabra más larga. Todo en el mismo archivo

-->

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 9</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow-sm p-4">
            <h2 class="mb-4">Extracción de la palabra más larga</h2>

            <form id="formTexto" method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                <div class="mb-3">
                    <label for="cadena" class="form-label">Introduzca un texto:</label>
                    <input type="text" class="form-control" id="cadena" name="cadena" required>
                </div>
                <button type="submit" class="btn btn-primary mb-3">Enviar texto</button>
            </form>

            <?php
            // Comprobamos si se ha enviado el formulario
            if (isset($_POST['cadena'])) {
                $cadena = trim($_POST['cadena']);
                // 1. Partimos la frase por los espacios en un array de palabras
                $palabras = explode(" ", $cadena);

                // 2. Variable donde iremos guardando la ganadora
                $masLarga = "";

                // 3. Recorremos palabra por palabra comparando su longitud
                foreach ($palabras as $palabra) {
                    if (mb_strlen($palabra, 'UTF-8') > mb_strlen($masLarga, 'UTF-8')) {
                        $masLarga = $palabra;
                    }
                }

                // 4. Mostramos el resultado
                $longitud = mb_strlen($masLarga, 'UTF-8');
                echo "<div class='alert alert-success'> La palabra más larga es: <strong>" . htmlspecialchars($masLarga) . "</strong> ($longitud letras)</div>";
            }
            ?>
        </div>
    </div>
</body>
</html>