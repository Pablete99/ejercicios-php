/*
11- Haz un programa PHP que incluya una función swap(n1, n2) que
intercambie los valores de los dos parámetros. Haz también una función que
invierta el orden de los componentes de un array usando swap. Luego, pasa
estas dos funciones a la librería functionsRel3.php.

*/

<?php
// Función 1: Intercambia los valores de dos variables pasadas por referencia (&)
function swap(&$n1, &$n2): void {
    $aux = $n1; // Guardamos el valor de $n1 para no perderlo al machacarlo
    $n1 = $n2;  // Metemos el valor de $n2 dentro de $n1
    $n2 = $aux; // Metemos el valor guardado ($aux) dentro de $n2
}

// Función 2: Invierte el orden de un array usando swap()
// También lo pasamos por referencia (&$arr) para que modifique el array original
function invertirArray(array &$arr): void {
    $inicio = 0;
    $fin = count($arr) - 1;

    while ($inicio < $fin) {
        swap($arr[$inicio], $arr[$fin]);
        $inicio++;
        $fin--;
    }
}
?>