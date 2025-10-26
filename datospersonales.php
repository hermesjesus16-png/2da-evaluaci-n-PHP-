<?php
class Rectangulo {
    public $base;
    public $altura;
    
    // Constructor
    public function __construct($base, $altura) {
        $this->base = $base;
        $this->altura = $altura;
        echo "Rectángulo creado: Base: $this->base, Altura: $this->altura\n";
    }
    
    // Método para calcular el área
    public function calcularArea() {
        $area = $this->base * $this->altura;
        echo "Área: $this->base × $this->altura = $area\n";
        return $area;
    }
    
    // Método para determinar si es un cuadrado
    public function esCuadrado() {
        if ($this->base == $this->altura) {
            echo "¡Es un CUADRADO! (Base = Altura)\n";
            return true;
        } else {
            echo "Es un RECTÁNGULO (Base ≠ Altura)\n";
            return false;
        }
    }
    
    // Mostrar información
    public function mostrarInfo() {
        echo "Base: $this->base | Altura: $this->altura\n";
    }
}

// contexto
echo "=== FIGURAS GEOMÉTRICAS ===\n";

// Crear rectángulos
$figura1 = new Rectangulo(5, 3);
$figura1->calcularArea();
$figura1->esCuadrado();

echo "\n";

$figura2 = new Rectangulo(4, 4);
$figura2->calcularArea();
$figura2->esCuadrado();
?>