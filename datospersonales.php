<?php
class Usuario {
    public $username;
    private $password;
    
    // Constructor
    public function __construct($username, $password) {
        $this->username = $username;
        $this->password = $password;
        echo "Usuario creado: $this->username\n";
    }
    
    // Metodo para verificar la clave
    public function verificarPassword($passwordIngresada) {
        if ($passwordIngresada === $this->password) {
            echo "✓ Contraseña CORRECTA para $this->username\n";
            return true;
        } else {
            echo "✗ Contraseña INCORRECTA para $this->username\n";
            return false;
        }
    }
    
    // Mostrar información (sin mostrar contraseña importante)
    public function mostrarInfo() {
        echo "Usuario: $this->username\n";
    }
}

// EJEMPLO DE USO
echo "=== SISTEMA DE USUARIOS ===\n";

// Crear usuarios
$usuario1 = new Usuario("temi", "clave123");
$usuario2 = new Usuario("nado", "password456");

echo "\n--- Verificación de contraseñas ---\n";
$usuario1->verificarPassword("clave123");     // Correcta
$usuario1->verificarPassword("clave456");     // Incorrecta
$usuario2->verificarPassword("password456");  // Correcta
$usuario2->verificarPassword("pass456");      // Incorrecta

echo "\n--- Información de usuarios ---\n";
$usuario1->mostrarInfo();
$usuario2->mostrarInfo();
?>