/** 
7- Haz un script PHP que practique varias funciones de fecha y hora. Para ello,
consulta la dirección: PHP: Fecha/Hora - Manual Explora así mismo la
aritmética de date-time
Crea tus propias funciones que devuelvan, una el nombre del día de la
semana en español y otra, el nombre del mes en español
*/

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 7 </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 700px;">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="card-title mb-4">Fechas en Español y Aritmética DateTime</h2>

                <?php
                date_default_timezone_set('Europe/Madrid');

                // 1. Función que devuelve el día de la semana actual en español
                function diaSemanaActual(): string {
                    $dias = [
                        1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles',
                        4 => 'Jueves', 5 => 'Viernes', 6 => 'Sábado', 7 => 'Domingo'
                    ];
                    return $dias[(int)date('N')];
                }

                // 2. Función que devuelve el mes actual en español
                function mesActual(): string {
                    $meses = [
                        1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
                        5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
                        9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
                    ];
                    return $meses[(int)date('n')];
                }

                // --- Prácticas con la clase DateTime ---
                $ahora = new DateTime(); // Fecha y hora exactas de hoy

                // Sumar 15 días con modify()
                $dentroDe15Dias = (new DateTime())->modify('+15 days');

                // Restar 2 meses con DateInterval y sub()
                $hace2Meses = (new DateTime())->sub(new DateInterval('P2M'));

                // Diferencia entre dos fechas con diff() (ej. hasta Año Nuevo 2027)
                $anioNuevo = new DateTime('2027-01-01');
                $diferencia = $ahora->diff($anioNuevo);
                ?>

                <!-- Resultado de tus funciones -->
                <div class="alert alert-primary fs-5">
                    Hoy es <strong><?= diaSemanaActual() ?></strong>, 
                    <?= date('d') ?> de <strong><?= mesActual() ?></strong> de <?= date('Y') ?> 
                    (<?= date('H:i:s') ?>)
                </div>

                <!-- Resultados de aritmética DateTime -->
                <h5 class="mt-4 mb-3">Aritmética con <code>DateTime</code></h5>
                <ul class="list-group">
                    <li class="list-group-item">
                        <strong>Formato ISO actual:</strong> <?= $ahora->format('Y-m-d H:i:s') ?>
                    </li>
                    <li class="list-group-item">
                        <strong>Dentro de 15 días (<code>modify('+15 days')</code>):</strong> <?= $dentroDe15Dias->format('d/m/Y') ?>
                    </li>
                    <li class="list-group-item">
                        <strong>Hace 2 meses (<code>sub(new DateInterval('P2M'))</code>):</strong> <?= $hace2Meses->format('d/m/Y') ?>
                    </li>
                    <li class="list-group-item">
                        <strong>Días que faltan para Año Nuevo 2027 (<code>diff()</code>):</strong> <?= $diferencia->days ?> días
                    </li>
                </ul>

            </div>
        </div>
    </div>
</body>