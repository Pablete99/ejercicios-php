<?php
/*
4- Introduce todas las funciones de los ejercicios del 1 al 3 de esta relación en
una librería denominada relacion3.php y prueba a incluirla e invocarla desde
una nueva versión de alguno de los ejercicios anteriores, anulando con
comentarios la declaración

11- Haz un programa PHP que incluya una función swap(n1, n2) que
intercambie los valores de los dos parámetros. Haz también una función que
invierta el orden de los componentes de un array usando swap. Luego, pasa
estas dos funciones a la librería functionsRel3.php.

*/

// --- EJERCICIO 1 ---
function esPrimo(int $num): bool {
    if ($num <= 1) {
        return false;
    }
    for ($i = 2; $i <= sqrt($num); $i++) {
        if ($num % $i === 0) {
            return false;
        }
    }
    return true;
}

// --- EJERCICIO 2 ---
function factorialNumero(int $numero): int {
    $resultado = 1;
    for ($i = 1; $i <= $numero; $i++) {
        $resultado *= $i;
    }
    return $resultado;
}

function factorialRecursivo(int $numero): int {
    if ($numero <= 1) {
        return 1;
    }
    return $numero * factorialRecursivo($numero - 1);
}

// --- EJERCICIO 3 ---
function mcdRestas(int $a, int $b): int {
    while ($a !== $b) {
        if ($a > $b) {
            $a = $a - $b;
        } else {
            $b = $b - $a;
        }
    }
    return $a;
}

function mcdRestasRecursivo(int $a, int $b): int {
    if ($a === $b) {
        return $a;
    }
    return ($a > $b) 
        ? mcdRestasRecursivo($a - $b, $b) 
        : mcdRestasRecursivo($a, $b - $a);
}

function mcdEuclides(int $a, int $b): int {
    while ($b !== 0) {
        $resto = $a % $b;
        $a = $b;
        $b = $resto;
    }
    return $a;
}

function mcdEuclidesRecursivo(int $a, int $b): int {
    if ($b === 0) {
        return $a;
    }
    return mcdEuclidesRecursivo($b, $a % $b);
}

?>