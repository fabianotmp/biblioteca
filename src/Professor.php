<?php 

namespace Fabziano\Biblioteca;

class Professor extends Usuario{

    private const LIMITE_LIVROS = 3;


    public function podePegarLivro(): bool{
        return count($this->livrosEmprestados) < self::LIMITE_LIVROS;
    }

}