<?php

declare(strict_types=1);

/**
 * Novedades recientes de PHP 8.4, 8.5 y 8.6
 * -----------------------------------------
 * Ejecuta con:  php 10_php_moderno/novedades_recientes.php
 */

echo '== Buscar en arrays sin escribir un bucle (PHP 8.4) ==' . PHP_EOL;

$numeros = [3, 8, 12, 5];
$esMayorQueDiez = fn(int $n): bool => $n > 10;

var_dump(array_find($numeros, $esMayorQueDiez));  // 12: el primero que cumple
var_dump(array_any($numeros, $esMayorQueDiez));   // true: alguno cumple
var_dump(array_all($numeros, $esMayorQueDiez));   // false: no todos cumplen


echo PHP_EOL . '== new sin paréntesis extra (PHP 8.4) ==' . PHP_EOL;

class Saludo {
    public function texto(): string {
        return 'Hola';
    }
}

// Antes había que escribir (new Saludo())->texto().
echo new Saludo()->texto() . PHP_EOL;


echo PHP_EOL . '== Operador pipe |> (PHP 8.5) ==' . PHP_EOL;

// El resultado de cada paso pasa como argumento al siguiente, y se lee en orden.
$slug = '  Hola Mundo  '
    |> trim(...)
    |> strtolower(...)
    |> (fn(string $texto): string => str_replace(' ', '-', $texto));

echo $slug . PHP_EOL; // hola-mundo

// Sin el operador, habría que leerlo de adentro hacia afuera:
echo str_replace(' ', '-', strtolower(trim('  Hola Mundo  '))) . PHP_EOL;


echo PHP_EOL . '== Limitar un número a un rango con clamp (PHP 8.6) ==' . PHP_EOL;

// Antes había que combinar max() y min().
echo clamp(150, 0, 100) . PHP_EOL; // 100
echo clamp(-5, 0, 100)  . PHP_EOL; // 0


echo PHP_EOL . '== Aplicación parcial de funciones (PHP 8.6) ==' . PHP_EOL;

// El ? deja un argumento pendiente: se obtiene una función nueva que solo pide ese.
$conGuiones = str_replace(' ', '-', ?);
echo $conGuiones('uno dos tres') . PHP_EOL; // uno-dos-tres

// Combina bien con el operador pipe, sin necesidad de una función flecha:
echo ('  Hola Mundo  ' |> trim(...) |> strtolower(...) |> str_replace(' ', '-', ?)) . PHP_EOL; // hola-mundo
