<?php

class Conta
{
    private string $nome;
    private string $cpf;
    private int $numero;
    private float $saldo;

    public function __construct(string $nome, string $cpf, int $numero, float $saldo)
    {
        $this->nome = $nome;
        $this->cpf = $cpf;
        $this->numero = $numero;
        $this->saldo = $saldo;
    }

    public function depositar(float $valor)
    {
        $this->saldo += $valor;
        echo "Depósito de R$ {$valor} realizado com sucesso.\n";
    }

    public function sacar(float $valor)
    {
        if ($valor > $this->saldo) {
            echo "Saldo insuficiente para saque de R$ {$valor}.\n";
        } else {
            $this->saldo -= $valor;
            echo "Saque de R$ {$valor} realizado com sucesso.\n";
        }
    }

    public function imprimirSaldo(): void
    {
        echo "Saldo atual: R$ {$this->saldo}\n";
    }
}

$conta = new Conta("João da Silva", "123.456.789-00", 1, 0);

$conta->depositar(100);
$conta->sacar(50);
$conta->imprimirSaldo();
