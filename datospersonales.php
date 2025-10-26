<?php
class BancoVenezuela {
    public $saldo;
    
    // Constructor: abre la cuenta con saldo inicial en dolares PAPA!
    // me ayude un poco con la ia para aprender como hacer codigo profe :c
    public function __construct($saldoInicial = 0) {
        $this->saldo = $saldoInicial;
        echo "Cuenta abierta con saldo: $" . $this->saldo . "\n";
    }
    
    // Metodo para depositar los dolares 
    public function depositar($monto) {
        $this->saldo += $monto;
        echo "Depósito: +$$monto | Saldo actual: $" . $this->saldo . "\n";
    }
    
    // Metodo para retirar esos dolares(con un else para evitar errores con negativos)
    public function retirar($monto) {
        if ($monto <= $this->saldo) {
            $this->saldo -= $monto;
            echo "Retiro: -$$monto | Saldo actual: $" . $this->saldo . "\n";
        } else {
            echo "ERROR: Fondos insuficientes. Saldo: $" . $this->saldo . "\n";
        }
    }
    
    // Método para consultar saldo
    public function consultarSaldo() {
        echo "Saldo actual: $" . $this->saldo . "\n";
        return $this->saldo;
    }
}

// contexto para que se entienda que es una banco
echo "=== Banco Venezuela ===\n";

// Crear cuenta con 100 verdes en el banco venezuela a bcv :c sorry
$cuenta = new CuentaBancaria(100);

// Realizar operaciones
$cuenta->depositar(50);     // Depositar $50
$cuenta->retirar(30);       // Retirar $30
$cuenta->retirar(200);      // Intentar retirar $200 (error)
$cuenta->depositar(25);     // Depositar $25
$cuenta->consultarSaldo();  // Consultar saldo final
?>