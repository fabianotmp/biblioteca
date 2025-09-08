<?php

namespace Fabziano\Biblioteca;

abstract class Usuario{
    protected array $itensEmprestados = [];

    public function __construct(protected string $nome){}

    abstract function podePegarItem(): bool;

    public function adicionarItemEmprestado(Item $item): void
    {
        if($this->podePegarItem()){
            $this->itensEmprestados[] = $item;
        }
    }

    public function removerItemEmprestado(Item $item): void
    {
        $this->itensEmprestados = array_filter(
            $this->itensEmprestados, 
            function($itemAtual) use ($item){
                return $itemAtual !== $item;
        });
    }

    public function listarItensEmprestado(): array
    {
        return $this->itensEmprestados;
    }
}