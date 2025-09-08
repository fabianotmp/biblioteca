<?php 

namespace Fabziano\Biblioteca;

class Visitante extends Usuario{

    public function podePegarItem(): bool{
        return false;
    }

}