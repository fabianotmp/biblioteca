<?php 

namespace Fabziano\Biblioteca;

class Aluno extends Usuario{

    private const LIMITE_LIVROS = 1;


    public function podePegarItem(): bool{
        return count($this->itensEmprestados) < self::LIMITE_LIVROS;
    }

}