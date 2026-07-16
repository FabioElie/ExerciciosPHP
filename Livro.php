<?php

class Livro
{
    private string $nome;
    private string $autor;
    private string $editora;
    private int $paginas;

    public function __construct(string $nome, string $autor, string $editora, int $paginas)
    {
        $this->nome = $nome;
        $this->autor = $autor;
        $this->editora = $editora;
        $this->paginas = $paginas;
    }

    public function alterarEditora(string $novaEditora)
    {
        $this->editora = $novaEditora;
    }

    public function mostrarPaginas()
    {
        echo "Páginas: {$this->paginas}\n";
    }

    public function getEditora()
    {
        return $this->editora;
    }
}

$livro = new Livro("O Senhor dos Anéis", "J.R.R. Tolkien", "HarperCollins", 1216);

$livro->mostrarPaginas();

$livro->alterarEditora("Nova Editora");
echo "A nova editora é: {$livro->getEditora()}\n";
