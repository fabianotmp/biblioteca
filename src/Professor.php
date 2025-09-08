<?php 

namespace Fabziano\Biblioteca;

class Professor extends Usuario{

    private const LIMITE_LIVROS = 3;


    public function podePegarItem(): bool{
        return count($this->itensEmprestados) < self::LIMITE_LIVROS;
    }

}