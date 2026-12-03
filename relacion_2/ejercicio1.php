<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora PHP</title>
</head>
<body>
    <h2>Calculadora PHP</h2>
    
    <!-- Para probar las diferencias, cambia method="POST" por method="GET" -->
    <form action="" method="POST">
        <label for="num1">Número 1:</label>
        <!-- Controles de validación HTML: type="number", required y step="1" para forzar enteros -->
        <input type="number" name="num1" id="num1" required step="1">
        <br><br>

        <label for="operador">Operador:</label>
        <select name="operador" id="operador" required>
            <option value="">Selecciona...</option>
            <option value="+">Suma (+)</option>
            <option value="-">Resta (-)</option>
            <option value="*">Multiplicación (*)</option>
            <option value="/">División (/)</option>
            <option value="%">Módulo (%)</option>
        </select>
        <br><br>

        <label for="num2">Número 2:</label>
        <input type="number" name="num2" id="num2" required step="1">
        <br><br>

        <button type="submit">Calcular</button>
    </form>

    <?php
    // Captación de datos
    // Usamos $_REQUEST para que el código funcione igual tanto si pruebas con GET como con POST en el formulario.
    // En un entorno real, usarías estrictamente $_POST o $_GET según el método definido.
    if (isset($_REQUEST['num1']) && isset($_REQUEST['num2']) && isset($_REQUEST['operador'])) {
        
        // Forzamos el tipo de dato a entero (cast) por seguridad
        $num1 = (int)$_REQUEST['num1'];
        $num2 = (int)$_REQUEST['num2'];
        $operador = $_REQUEST['operador'];
        $resultado = 0;
        $error = false;

        echo "<hr><h3>Resultado:</h3>";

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
                    echo "<p style='color:red;'>Error: No se puede dividir entre cero.</p>";
                    $error = true;
                } else {
                    $resultado = $num1 / $num2;
                }
                break;
            case '%':
                if ($num2 === 0) {
                    echo "<p style='color:red;'>Error: No se puede calcular el módulo por cero.</p>";
                    $error = true;
                } else {
                    $resultado = $num1 % $num2;
                }
                break;
            default:
                echo "<p style='color:red;'>Operador no válido.</p>";
                $error = true;
                break;
        }

        if (!$error) {
            echo "<p>$num1 $operador $num2 = <strong>$resultado</strong></p>";
        }
    }
    ?>
</body>
</html>