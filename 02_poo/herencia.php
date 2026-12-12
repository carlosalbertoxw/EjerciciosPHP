<?php

declare(strict_types=1);

/**
 * Encapsulamiento y Herencia
 * --------------------------
 * Este ejercicio junta dos ideas clave de la POO:
 *
 * 1) ENCAPSULAMIENTO: las propiedades son "private", así que solo se pueden ver
 *    o cambiar desde DENTRO de la clase. Para usarlas desde fuera creamos
 *    métodos públicos:
 *      - los "get" (getters) sirven para LEER un valor.
 *      - los "set" (setters) sirven para ASIGNARLO, y pueden rechazarlo.
 *    Así la clase controla cómo se usan sus datos.
 *
 * 2) HERENCIA: con "extends", la clase Alumno HEREDA todo lo de Persona
 *    y además agrega lo suyo (numeroControl).
 *    Se reutiliza código sin repetirlo: un Alumno ES una Persona.
 *
 * (Para la versión moderna y más corta de una clase, mira propiedades_tipadas.php)
 * Ejecuta con:  php 02_poo/herencia.php
 */

// Clase base o "padre".
class Persona {

    private string $nombre;
    private int $edad;

    public function __construct(string $nombre, int $edad) {
        $this->nombre = $nombre;
        $this->setEdad($edad); // pasa por el setter para que también se valide aquí
    }

    public function getNombre(): string {
        return $this->nombre;
    }

    public function getEdad(): int {
        return $this->edad;
    }

    public function setEdad(int $edad): void {
        if ($edad < 0) {
            throw new InvalidArgumentException('La edad no puede ser negativa');
        }
        $this->edad = $edad;
    }
}

// Clase "hija": hereda de Persona y añade lo propio de un alumno.
class Alumno extends Persona {

    private int $numeroControl;

    public function __construct(string $nombre, int $edad, int $numeroControl) {
        parent::__construct($nombre, $edad); // reutiliza el constructor del padre
        $this->numeroControl = $numeroControl;
    }

    public function getNumeroControl(): int {
        return $this->numeroControl;
    }
}

// --- Uso ---
$alumno = new Alumno('Carlos', 30, 1409011110);

// Métodos heredados de Persona:
$alumno->setEdad(31);
echo 'Nombre: ' . $alumno->getNombre() . PHP_EOL;
echo 'Edad: '   . $alumno->getEdad()   . PHP_EOL;

// Método propio de Alumno:
echo 'NC: ' . $alumno->getNumeroControl() . PHP_EOL;

// El setter protege el dato:
try {
    $alumno->setEdad(-5);
} catch (InvalidArgumentException $e) {
    echo 'Error: ' . $e->getMessage() . PHP_EOL;
}

// $alumno->edad = -5; // <- esto daría error: la propiedad es private.
