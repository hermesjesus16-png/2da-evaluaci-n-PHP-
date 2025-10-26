<?php
class Esclavo {
    public $nombre;
    public $salario;
    
    // Constructor (me pase llamando asi a la clase jajaja)
    public function __construct($nombre, $salario) {
        $this->nombre = $nombre;
        $this->salario = $salario;
        echo "Esclavo creado: $this->nombre | Salario en bcv: $$this->salario\n";
    }
    
    // Método para calcular aumento en bcv
    public function calcularAumento($porcentaje) {
        $aumento = $this->salario * ($porcentaje / 100);
        $nuevoSalario = $this->salario + $aumento;
        
        echo "Aumento del $porcentaje%: +$$aumento | Nuevo salario: $$nuevoSalario\n";
        return $nuevoSalario;
    }
    
    // Método para aplicar el aumento (actualizar salario)
    public function aplicarAumento($porcentaje) {
        $this->salario = $this->calcularAumento($porcentaje);
    }
    
    // Mostrar información del esclavo
    public function mostrarInfo() {
        echo "Esclavo: $this->nombre | Bolivares actuales: $$this->salario\n";
    }
}

// EJEMPLO DE USO
echo "=== SISTEMA DE escla... Empleados ===\n";

// Crear empleados
$empleado1 = new Empleado("Persona con pocos derechos", 3000);
$empleado2 = new Empleado("persona con menos derechos", 2500);

echo "\n--- Aplicando aumentos en bcv ---\n";
$empleado1->aplicarAumento(10);  // 10% de aumento
$empleado2->aplicarAumento(15);  // 15% de aumento

echo "\n--- Información final ---\n";
$empleado1->mostrarInfo();
$empleado2->mostrarInfo();
?>