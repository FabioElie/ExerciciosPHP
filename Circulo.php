<?php

class Circulo
{
    private float $raio;

    public function __construct(float $raio)
    {
        $this->raio = $raio;
    }

    public function imprimirRaio(): void
    {
        echo "Raio: {$this->raio}\n";
    }

    public function calcularArea(): float
    {
        return 3.14 * ($this->raio ** 2);
    }


    public function calcularCircunferencia(): float
    {
        return 2 * 3.14 * $this->raio;
    }
}

$circulo = new Circulo(5);

$circulo->imprimirRaio();
echo "Área: " . $circulo->calcularArea() . "\n";
echo "Circunferência: " . $circulo->calcularCircunferencia() . "\n";
