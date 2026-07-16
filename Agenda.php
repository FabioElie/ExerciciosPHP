<?php

class Agenda
{
    private int $dia;
    private int $mes;
    private int $ano;
    private array $anotacao;

    public function __construct(int $dia, int $mes, int $ano, array $anotacao = [])
    {
        $this->dia = $dia;
        $this->mes = $mes;
        $this->ano = $ano;
        $this->anotacao = $anotacao;
    }

    public function validar_data(): bool
    {
        return checkdate($this->mes, $this->dia, $this->ano);
    }

    public function anotar_tarefa(string $anotacao): void
    {
        $this->anotacao[] = $anotacao;
    }

    public function Mostrar_anotacao(): void
    {
        echo "Data: {$this->dia}/{$this->mes}/{$this->ano}\n";
        echo "Anotações:\n";
        foreach ($this->anotacao as $item) {
            echo "- {$item}\n";
        }
    }
}

$agenda = new Agenda(16, 7, 2026);

$agenda->anotar_tarefa("Reunião com o time às 15h");
$agenda->anotar_tarefa("Enviar relatório as 17h");
$agenda->Mostrar_anotacao();
