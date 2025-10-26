<?php
class Calculadora {
    private $historial = [];
    
    // Métodos de operaciones (me ayude con la ia para tener una idea como hacerle)
    public function sumar($a, $b) {
        $resultado = $a + $b;
        $this->agregarAlHistorial("$a + $b = $resultado");
        return $resultado;
    }
    
    public function restar($a, $b) {
        $resultado = $a - $b;
        $this->agregarAlHistorial("$a - $b = $resultado");
        return $resultado;
    }
    
    public function multiplicar($a, $b) {
        $resultado = $a * $b;
        $this->agregarAlHistorial("$a * $b = $resultado");
        return $resultado;
    }
    
    //evitamos el error con el 0(porque si no explota la calculadora)
    public function dividir($a, $b) {
        if ($b == 0) {
            $this->agregarAlHistorial("$a / $b = ERROR (División por cero)");
            return "ERROR: División por cero";
        }
        $resultado = $a / $b;
        $this->agregarAlHistorial("$a / $b = $resultado");
        return $resultado;
    }
    
    // Método para agregar operación al historial
    private function agregarAlHistorial($operacion) {
        $this->historial[] = $operacion;
    }
    
    // Método para mostrar el historial (el foreach me salio en la php.net)
    public function mostrarHistorial() {
        echo "=== HISTORIAL DE OPERACIONES ===\n";
        foreach ($this->historial as $indice => $operacion) {
            echo ($indice + 1) . ". $operacion\n";
        }
    }
    
    // Método para limpiar el historial
    public function limpiarHistorial() {
        $this->historial = [];
        echo "Historial limpiado\n";
    }
}

// EJEMPLO DE USO
$calc = new Calculadora();

// Realizar operaciones
echo "Resultado suma: " . $calc->sumar(10, 5) . "\n";
echo "Resultado resta: " . $calc->restar(10, 5) . "\n";
echo "Resultado multiplicación: " . $calc->multiplicar(10, 5) . "\n";
echo "Resultado división: " . $calc->dividir(10, 5) . "\n";
echo "División por cero: " . $calc->dividir(10, 0) . "\n";

// Mostrar historial
echo "\n";
$calc->mostrarHistorial();
?>