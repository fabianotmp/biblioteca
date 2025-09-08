<?php

namespace Fabziano\Biblioteca;

abstract class Usuario{
    protected array $livrosEmprestados = [];

    public function __construct(protected string $nome){}

    abstract function podePegarLivro(): bool;

    public function adicionarLivroEmprestado(Livro $livro): void
    {
        if($this->podePegarLivro()){
            $this->livrosEmprestados[] = $livro;
        }
    }

    public function removerLivroEmprestado(Livro $livro): void
    {
        $this->livrosEmprestados = array_filter(
            $this->livrosEmprestados, 
            function($livroAtual) use ($livro){
                return $livroAtual !== $livro;
        });
    }

    public function listarLivrosEmprestado(): array
    {
        return $this->livrosEmprestados;
    }
}