<?php

namespace Fabziano\Biblioteca;

class Estante
{
    private array $livros = [];

    public function adicionarLivro(Livro $livro): void
    {
        $this->livros[] = $livro;
    }

    public function removerLivro(Livro $livro): void
    {
        $this->livros = array_filter(
            $this->livros, 
            function($livroAtual) use ($livro) {
                return $livroAtual !== $livro;
            });
    }

    public function verificarLivro(Livro $livro): bool
    {
        return in_array($livro, $this->livros);
    }

    public function buscarLivros(string $titulo): ?Livro
    {
        foreach($this->livros as $livro){
            if(str_contains(strtolower($livro->getTitulo()), strtolower($titulo))){
                    return $livro;
            }
        }
        return null;
    }

    public function listarDisponiveis(): array
    {
        return array_filter($this->livros, function($livroAtual){
            return $livroAtual->verificarDisponibilidade(); 
        });
    }
}