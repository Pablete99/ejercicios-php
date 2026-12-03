<!--
10- Haz un script que pida un texto como entrada y lo muestre con las
palabras en orden inverso. Todo en un mismo archivo php
-->

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 10</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow-sm p-4">
            <h2 class="mb-4">Transformación en orden inverso</h2>

            <form id="formTexto" method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                <div class="mb-3">
                    <label for="cadena" class="form-label">Introduzca un texto:</label>
                    <input type="text" class="form-control" id="cadena" name="cadena" required
                        value="<?php echo isset($_POST['cadena']) ? htmlspecialchars($_POST['cadena']) : ''; ?>">
                </div>
                <button type="submit" class="btn btn-primary mb-3">Enviar texto</button>
            </form>

            <?php
            if (isset($_POST['cadena'])) {
                $cadena = trim($_POST['cadena']);

                // 1. Partimos la frase en un array de palabras
                // Si escriben "Hola soy Paco", $palabras es [0 => 'Hola', 1 => 'soy', 2 => 'Paco']
                $palabras = explode(" ", $cadena);

                // 2. Recorremos desde la última posición (count - 1) hasta la 0
                $textoInvertido = "";
                for ($i = count($palabras) - 1; $i >= 0; $i--) {
                    $textoInvertido .= $palabras[$i] . " ";
                }

                // 3. Mostramos el resultado limpiando el último espacio sobrante
                echo "<div class='alert alert-success'><strong>Palabras al revés:</strong> " . htmlspecialchars(trim($textoInvertido)) . "</div>";
            }

            /**
             * if (isset($_POST['cadena'])) {
             * $cadena = trim($_POST['cadena']);
             * 
             * $palabras = explode(" ", $cadena);               // Parte el texto en array
             * $palabrasAlReves = array_reverse($palabras);     // Invierte el orden del array
             * $textoInvertido = implode(" ", $palabrasAlReves); // Vuelve a unirlo en un string
             * 
             * echo "<div class='alert alert-success'> <strong>Palabras al revés:</strong> " . htmlspecialchars($textoInvertido) . "</div>";
             * }
             */
            ?>
        </div>
    </div>
</body>
</html>