<?php
class Producto {
    public $nombre;
    public $precio;
    public $stock;
    
    // le metemos un contructor como debe ser
    public function __construct($nombre, $precio, $stock) {
        $this->nombre = $nombre;
        $this->precio = $precio;
        $this->stock = $stock;
        echo "Productazo: $this->nombre | Precio en Euro: $$this->precio | Stock: $this->stock unidades\n";
    }
    
    // Método para aplicar descuento,ahora usamos el euro porque somos europeos
    public function aplicarDescuento($porcentaje) {
        $descuento = $this->precio * ($porcentaje / 100);
        $this->precio -= $descuento;
        echo "Descuento aplicado, en Euros: $porcentaje% | Nuevo precio: $$this->precio\n";
    }
    
    // Método para mostrar información del producto
    public function mostrarInfo() {
        echo "Producto: $this->nombre | Precio: $$this->precio | Stock: $this->stock unidades\n";
    }
    
    // Método para vender producto (reducir stock)
    public function vender($cantidad) {
        if ($cantidad <= $this->stock) {
            $this->stock -= $cantidad;
            echo "Vendido: $cantidad $this->nombre | Stock restante: $this->stock\n";
        } else {
            echo "ERROR: Stock insuficiente. Solo hay $this->stock unidades\n";
        }
    }
}

// EJEMPLO DE USO
echo "=== TIENDA DE PRODUCTOS EN EUROS (Si la UTS Vendiera cosas) ===\n";

// Crear productos
$producto1 = new Producto("Laptop", 1000, 5);
$producto2 = new Producto("Mouse", 50, 20);

echo "\n--- Operaciones ---\n";

// Aplicar descuentos
$producto1->aplicarDescuento(15);  // 15% de descuento
$producto2->aplicarDescuento(10);  // 10% de descuento

echo "\n--- Ventas ---\n";
// Realizar ventas
$producto1->vender(2);
$producto2->vender(25);  // Intentar vender más del stock disponible
$producto2->vender(5);

echo "\n--- Información Final ---\n";
$producto1->mostrarInfo();
$producto2->mostrarInfo();
?>