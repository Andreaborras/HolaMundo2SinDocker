<?php

use PHPUnit\Framework\TestCase;
use App\Producto;

class ProductoTest extends TestCase
{
    // Test 1: Verificar que obtenerProductoAleatorio devuelve un array
    public function testObtenerProductoAleatorioDevuelveArray()
    {
        $producto = new Producto();
        $resultado = $producto->obtenerProductoAleatorio();
        
        $this->assertIsArray($resultado);
    }

    // Test 2: Verificar que el array tiene las claves correctas
    public function testProductoTieneClavesCorrectas()
    {
        $producto = new Producto();
        $resultado = $producto->obtenerProductoAleatorio();
        
        $this->assertArrayHasKey('nombre', $resultado);
        $this->assertArrayHasKey('precio', $resultado);
        $this->assertArrayHasKey('stock', $resultado);
    }

    // Test 3: Verificar hayStock con producto existente
    public function testHayStockConProductoExistente()
    {
        $producto = new Producto();
        
        $this->assertTrue($producto->hayStock('Laptop'));
    }

    // Test 4: Verificar hayStock con producto inexistente
    public function testHayStockConProductoInexistente()
    {
        $producto = new Producto();
        
        $this->assertFalse($producto->hayStock('ProductoQueNoExiste'));
    }



    // Test 5: Verificar contarProductos
    public function testContarProductos()
    {
        $producto = new Producto();
        
        $this->assertEquals(3, $producto->contarProductos());
    }
}
