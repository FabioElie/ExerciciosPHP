<?php

class Pessoa
{
    private string $nome;
    private int $idade;
    private string $endereco;

    public function __construct(string $nome, int $idade, string $endereco)
    {
        $this->nome = $nome;
        $this->idade = $idade;
        $this->endereco = $endereco;
    }

    public function mostrarNome(): void
    {
        echo "Nome: {$this->nome}\n";
    }

    public function alterarIdade(int $novaIdade): void
    {
        $this->idade = $novaIdade;
    }

    public function mostrarIdade(): void
    {
        echo "Idade: {$this->idade}\n";
    }

    public function imprimirEndereco(): void
    {
        echo "Endereço: {$this->endereco}\n";
    }
}

$pessoa = new Pessoa("João da Silva", 30, "Rua das Flores, 123");

$pessoa->mostrarNome();
$pessoa->imprimirEndereco();

$pessoa->alterarIdade(31);
$pessoa->mostrarIdade();
