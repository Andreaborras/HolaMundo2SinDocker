<?php

use PHPUnit\Framework\TestCase;
use App\Calculadora;  // Cambia por el namespace y nombre de la clase real

class CalculadoraTest extends TestCase
{
    // Aquí van los métodos de test
    public function testSumar()

    {
        // 1. ARRANGE: Crear el objeto
        $objeto = new App\Calculadora();

        // 2. ACT: Llamar al método
        $resultado = $objeto->sumar(2, 3);

        // 3. ASSERT: Verificar el resultado
        $this->assertEquals(5, $resultado);
    }
}
