<?php
class Vehiculo {
    public $marca;
    public $velocidad;
    
    // Constructor
    public function __construct($marca) {
        $this->marca = $marca;
        $this->velocidad = 0;
        echo "Vehículo creado: $this->marca | Velocidad: $this->velocidad km/h\n";
    }
    
    // Método para acelerar (límite máximo: 120 km/h)
    public function acelerar($incremento) {
        $nuevaVelocidad = $this->velocidad + $incremento;
        
        //378 es la velocidad maxima de F1 profe, agarre dato
        if ($nuevaVelocidad <= 378) {
            $this->velocidad = $nuevaVelocidad;
            echo "Acelerando: +$incremento km/h | Velocidad: $this->velocidad km/h\n";
        } else {
            $this->velocidad = 400;
            echo "LÍMITE: Velocidad máxima alcanzada (120 km/h)\n";
        }
    }
    
    // Método para frenar (límite mínimo: 0 km/h)
    public function frenar($decremento) {
        $nuevaVelocidad = $this->velocidad - $decremento;
        
        if ($nuevaVelocidad >= 0) {
            $this->velocidad = $nuevaVelocidad;
            echo "Frenando: -$decremento km/h | Velocidad: $this->velocidad km/h\n";
        } else {
            $this->velocidad = 0;
            echo "El vehículo ya está detenido (0 km/h)\n";
        }
    }
    
    // Método para mostrar información
    public function mostrarInfo() {
        echo "Vehículo: $this->marca | Velocidad actual: $this->velocidad km/h\n";
    }
}

// EJEMPLO DE USO
echo "=== SIMULADOR DE VEHÍCULO ===\n";

// Crear vehículo
$miAuto = new Vehiculo("Toyota");

echo "\n--- Prueba de aceleración ---\n";
$miAuto->acelerar(30);
$miAuto->acelerar(50);
$miAuto->acelerar(60);  // Intentar superar el límite

echo "\n--- Prueba de frenado ---\n";
$miAuto->frenar(40);
$miAuto->frenar(100);  // Intentar frenar más de lo posible
$miAuto->frenar(20);

echo "\n--- Información final ---\n";
$miAuto->mostrarInfo();
?>