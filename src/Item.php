<?php

namespace Fabziano\Biblioteca; 

interface Item
{
    public function getTitulo(): string;
    public function marcarComoEmprestado();
    public function marcarComoDevolvido();
    public function verificarDisponibilidade();
}
