<!--
13- Pide una cadena de texto por formulario de entrada y muestra, en el
interior de un alert de Bootstrap diferente, cada uno de los siguientes resultados:
- Cadena del revés + si es palíndroma o no
- Cadena con las palabras del revés
- Toda en mayúsculas y toda en minúsculas
- Recuento de caracteres (incluidos espacios) y de palabras
- Resultado de aplicarle crypt, md5 y sha1
-->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 13 - Funciones de Strings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 750px;">
        <div class="card shadow-sm p-4">
            <h2 class="mb-4">Manejo de Strings en PHP</h2>

            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="mb-4">
                <div class="mb-3">
                    <label for="cadena" class="form-label">Introduzca un texto:</label>
                    <input type="text" class="form-control" id="cadena" name="cadena" required
                        value="<?php echo isset($_POST['cadena']) ? htmlspecialchars($_POST['cadena']) : 'Dabale arroz a la zorra el abad'; ?>">
                </div>
                <button type="submit" class="btn btn-primary">Analizar texto</button>
            </form>

            <?php
            if (isset($_POST['cadena'])) {
                $cadena = trim($_POST['cadena']);

                // --- 1. Cadena del revés y comprobación de palíndromo ---
                // Usamos una función auxiliar sencilla que soporta tildes y ñ (strrev() falla con tildes)
                $caracteres = mb_str_split($cadena);
                $cadenaAlReves = implode('', array_reverse($caracteres));

                // Para comprobar si es palíndroma (ej. "anilina" o "Dabale arroz a la zorra el abad"),
                // pasamos todo a minúsculas y quitamos los espacios en blanco antes de comparar
                $limpiaNormal  = str_replace(' ', '', mb_strtolower($cadena, 'UTF-8'));
                $limpiaAlReves = str_replace(' ', '', mb_strtolower($cadenaAlReves, 'UTF-8'));
                $esPalindroma  = ($limpiaNormal === $limpiaAlReves) ? 'SÍ es palíndroma' : 'NO es palíndroma';

                // --- 2. Cadena con las palabras del revés (igual que el Ej. 10) ---
                $palabras = explode(' ', $cadena);
                $palabrasAlReves = implode(' ', array_reverse($palabras));

                // --- 3. Mayúsculas y minúsculas (igual que el Ej. 8) ---
                $mayus = mb_strtoupper($cadena, 'UTF-8');
                $minus = mb_strtolower($cadena, 'UTF-8');

                // --- 4. Recuento de caracteres (con espacios) y palabras ---
                $numCaracteres = mb_strlen($cadena, 'UTF-8');
                $numPalabras   = count($palabras);

                // --- 5. Encriptación / Hashing: crypt, md5 y sha1 ---
                // Nota: crypt() requiere un segundo parámetro llamado "salt" (semilla)
                $resCrypt = crypt($cadena, 'rl');
                $resMd5   = md5($cadena);
                $resSha1  = sha1($cadena);
                ?>

                <!-- Alert 1: Cadena al revés + palíndroma -->
                <div class="alert alert-primary">
                    <strong>1. Caracteres del revés:</strong> <?= htmlspecialchars($cadenaAlReves) ?><br>
                    <strong>¿Es palíndroma?:</strong> <?= $esPalindroma ?>
                </div>

                <!-- Alert 2: Palabras del revés -->
                <div class="alert alert-secondary">
                    <strong>2. Palabras del revés:</strong> <?= htmlspecialchars($palabrasAlReves) ?>
                </div>

                <!-- Alert 3: Mayúsculas y minúsculas -->
                <div class="alert alert-success">
                    <strong>3. En mayúsculas:</strong> <?= htmlspecialchars($mayus) ?><br>
                    <strong>En minúsculas:</strong> <?= htmlspecialchars($minus) ?>
                </div>

                <!-- Alert 4: Recuento -->
                <div class="alert alert-warning">
                    <strong>4. Recuento:</strong> <?= $numCaracteres ?> caracteres (incluidos espacios) y <?= $numPalabras ?> palabras.
                </div>

                <!-- Alert 5: crypt, md5 y sha1 -->
                <div class="alert alert-dark mb-0">
                    <strong>5. Cifrado / Hash:</strong>
                    <ul class="mb-0 mt-1">
                        <li><code>crypt():</code> <?= htmlspecialchars($resCrypt) ?></li>
                        <li><code>md5():</code> <?= $resMd5 ?></li>
                        <li><code>sha1():</code> <?= $resSha1 ?></li>
                    </ul>
                </div>

            <?php } ?>
        </div>
    </div>
</body>
</html>.