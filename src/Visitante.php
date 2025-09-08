<?php 

namespace Fabziano\Biblioteca;

class Visitante extends Usuario{

    public function podePegarLivro(): bool{
        return false;
    }

}