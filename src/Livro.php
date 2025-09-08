<?php

namespace Fabziano\Biblioteca; 

class Livro implements Item
{
    private bool $estaDisponivel = true;

    public function __construct(private string $titulo,private string $autor){}

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function getAutor(): string
    {
        return $this->autor;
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
