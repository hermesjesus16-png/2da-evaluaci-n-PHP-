<?php
class Bodega {
    private $productos = [];
    
    // Agregar producto a la tienda
    public function agregarProducto($nombre, $precio, $stock) {
        $this->productos[] = [
            'nombre' => $nombre,
            'precio' => $precio,
            'stock' => $stock
        ];
        echo "Producto agregado: $nombre\n";
    }
    
    // Listar solo productos con stock disponible
    public function listarConStock() {
        echo "=== PRODUCTOS CON STOCK ===\n";
        $conStock = false;
        
        foreach ($this->productos as $producto) {
            if ($producto['stock'] > 0) {
                echo "- {$producto['nombre']} | Precio: \${$producto['precio']} | Stock: {$producto['stock']}\n";
                $conStock = true;
            }
        }
        
        if (!$conStock) {
            echo "No hay productos con stock disponible\n";
        }
    }
    
    // Listar todos los productos (incluyendo sin stock)
    public function listarTodos() {
        echo "=== TODOS LOS PRODUCTOS ===\n";
        foreach ($this->productos as $producto) {
            $stockMsg = $producto['stock'] > 0 ? $producto['stock'] : "SIN STOCK";
            echo "- {$producto['nombre']} | Precio: \${$producto['precio']} | Stock: $stockMsg\n";
        }
    }
}

// EJEMPLO DE USO
$tienda = new Tienda();

// Agregar productos
$tienda->agregarProducto("Laptop php", 1000, 3);
$tienda->agregarProducto("Mouse php", 25, 0);      // Sin stock
$tienda->agregarProducto("Teclado php", 80, 5);
$tienda->agregarProducto("Monitor php ", 300, 0);   // Sin stock

echo "\n";
$tienda->listarConStock();

echo "\n";
$tienda->listarTodos();
?>