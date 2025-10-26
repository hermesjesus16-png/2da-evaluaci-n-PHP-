<?php
class Biblioteca {
    private $libros = [];
    
    // Agregar libro a la biblioteca
    public function agregarLibro($titulo, $autor) {
        $this->libros[] = [
            'titulo' => $titulo,
            'autor' => $autor
        ];
        echo "Libro agregado: '$titulo' de $autor\n";
    }
    
    // Buscar libro por título
    public function buscarPorTitulo($tituloBuscado) {
        echo "Buscando: '$tituloBuscado'\n";
        
        foreach ($this->libros as $libro) {
            if (strtolower($libro['titulo']) == strtolower($tituloBuscado)) {
                echo " aca esta: '{$libro['titulo']}' de {$libro['autor']}\n";
                return $libro;
            }
        }
        
        echo " No se encontró '$tituloBuscado'\n";
        return null;
    }
    
    // Mostrar todos los libros
    public function mostrarTodos() {
        echo "=== TODOS LOS BOOKS ===\n";
        if (empty($this->libros)) {
            echo "La biblioteca está vacía\n";
            return;
        }
        
        foreach ($this->libros as $indice => $libro) {
            echo ($indice + 1) . ". '{$libro['titulo']}' - {$libro['autor']}\n";
        }
    }
}

// contexto
echo "=== BIBLIOTECA ===\n";

$bib = new Biblioteca();

// Agregar libros
$bib->agregarLibro("warhammer 40k", "Rick Priestley y Andy Chambers");
$bib->agregarLibro("el señor de los anillos libros", "J. R. R. Tolkien");
$bib->agregarLibro("El resplandor", "Stephen King");

echo "\n--- Búsquedas ---\n";
$bib->buscarPorTitulo("el señor de los anillos libros");
$bib->buscarPorTitulo("warhammer 40k");
$bib->buscarPorTitulo("El resplandor");  // Búsqueda en minúsculas

echo "\n";
$bib->mostrarTodos();
?>