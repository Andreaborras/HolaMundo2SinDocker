<?php
namespace App;

class Producto
{
    private $productos;

    public function __construct()
    {
        $this->productos = [
            ['nombre' => 'Laptop', 'precio' => 999.99, 'stock' => 10],
            ['nombre' => 'Mouse', 'precio' => 29.99, 'stock' => 50],
            ['nombre' => 'Teclado', 'precio' => 79.99, 'stock' => 30],
        ];
    }

    public function obtenerProductoAleatorio()
    {
        $indice = array_rand($this->productos);
        return $this->productos[$indice];
    }

    public function hayStock($nombreProducto)
    {
        foreach ($this->productos as $producto) {
            if ($producto['nombre'] === $nombreProducto) {
                return $producto['stock'] > 0;
            }
        }
        return false;
    }

    public function contarProductos()
    {
        return count($this->productos);
    }
}
