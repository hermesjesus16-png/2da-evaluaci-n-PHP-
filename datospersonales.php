<?php

class Alumno {
    // Propiedades de los alumnos
    private $nombre;
    private $edad;

    // Constructor para inicializar los objetos Alumno
    public function __construct($nombre, $edad) {
        $this->nombre = $nombre;
        $this->edad = $edad;
    }

    // Metodo para mostrar los datos del alumno
    public function mostrarDatos() {
        echo "Nombre: " . $this->nombre . "<br>";
        echo "Edad: " . $this->edad . " años<br>";
    }

    // Metodo para actualizar la edad
    public function actualizarEdad($nuevaEdad) {
        if (is_int($nuevaEdad) && $nuevaEdad > 0) {
            $this->edad = $nuevaEdad;
            echo "Edad actualizada correctamente.<br>";
        } else {
            echo "Error: La edad debe ser un número entero positivo.<br>";
        }
    }

    // get Para acceder a las propiedades privadas
    public function getNombre() {
        return $this->nombre;
    }

    public function getEdad() {
        return $this->edad;
    }
}

// Lo que mostrara eta cosa
$alumno1 = new Alumno("Juan Pérez", 20);
$alumno1->mostrarDatos();  // Muestra: Nombre: Juan Pérez, Edad: 20 años

$alumno1->actualizarEdad(21);
$alumno1->mostrarDatos();  // Muestra: Nombre: Juan Pérez, Edad: 21 años

$alumno1->actualizarEdad(-5);  // Error: La edad debe ser un número entero positivo.

?>