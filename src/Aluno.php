<?php 

namespace Fabziano\Biblioteca;

class Aluno extends Usuario{

    private const LIMITE_LIVROS = 1;


    public function podePegarLivro(): bool{
        return count($this->livrosEmprestados) < self::LIMITE_LIVROS;
    }

}