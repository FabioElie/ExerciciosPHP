<?php

class Triangulo
{
    private float $ladoA;
    private float $ladoB;
    private float $ladoC;

    public function __construct(float $ladoA, float $ladoB, float $ladoC)
    {
        $this->ladoA = $ladoA;
        $this->ladoB = $ladoB;
        $this->ladoC = $ladoC;
    }

    public function calcularPerimetro()
    {
        return $this->ladoA + $this->ladoB + $this->ladoC;
    }

    public function calcularArea()
    {
        //Fórmula: Primeiro descubra o semiperímetro (\(p\)), que é a metade da soma de todos os lados:
        $s = $this->calcularPerimetro() / 2;

        //Fórmula de Heron
        return sqrt($s * ($s - $this->ladoA) * ($s - $this->ladoB) * ($s - $this->ladoC));
    }

    public function getMaiorLado()
    {
        return max($this->ladoA, $this->ladoB, $this->ladoC);
    }
}

$triangulo = new Triangulo(10, 5, 7);

echo "Área: " . $triangulo->calcularArea() . "\n";
echo "Maior lado: " . $triangulo->getMaiorLado() . "\n";
