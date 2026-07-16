<?php

class Funcionario
{
    private string $nome;
    private string $sobrenome;
    private float $valorPorHora;
    private int $horasTrabalhadas;

    public function __construct(string $nome, string $sobrenome, float $valorPorHora, int $horasTrabalhadas)
    {
        $this->nome = $nome;
        $this->sobrenome = $sobrenome;
        $this->valorPorHora = $valorPorHora;
        $this->horasTrabalhadas = $horasTrabalhadas;
    }

    public function nomeCompleto(): string
    {
        return $this->nome . ' ' . $this->sobrenome;
    }

    public function calcularSalario(): float
    {
        return $this->valorPorHora * $this->horasTrabalhadas;
    }

    public function incrementarHoras(float $valorAdicionalPorHora){

        $this->valorPorHora += $valorAdicionalPorHora;
    }
}



$funcionario = new Funcionario("João", "Silva", 25.0, 160);
echo "Salário: R$ " . $funcionario->calcularSalario() . "\n";

$funcionario->incrementarHoras(5.0);
echo "Salário após incremento: R$ " . $funcionario->calcularSalario() . "\n";
