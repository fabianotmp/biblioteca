<?php

namespace Fabziano\Biblioteca; 

class Revista implements Item
{
    private bool $estaDisponivel = true;

    public function __construct(private string $titulo,private int $edicao){}

    public function getTitulo(): string
    {
        return $this->titulo;
    }
    
    public function marcarComoEmprestado()
    {
        $this->estaDisponivel = false;
    }
    
    public function marcarComoDevolvido()
    {
        $this->estaDisponivel= true;
    }

    public function verificarDisponibilidade()
    {
        return $this->estaDisponivel; 
    }
}