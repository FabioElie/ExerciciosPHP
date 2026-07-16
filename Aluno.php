<?php

class Aluno
{
    private string $nome;
    private string $ra;
    private array $notas;

    public function __construct(string $nome, string $ra, array $notas)
    {
        $this->nome = $nome;
        $this->ra = $ra;
        $this->notas = $notas;
    }

    public function mostrar_situacao(): string
    {
        $media = array_sum($this->notas) / count($this->notas);

        if ($media >= 7) {
            return "APROVADO";
        } elseif ($media >= 5) {
            return "EXAME";
        } else {
            return "REPROVADO";
        }
    }
}

$aluno = new Aluno("João da Silva", "123456", [8, 7.5, 6, 9]);

echo "Situação: " . $aluno->mostrar_situacao() . "\n";
