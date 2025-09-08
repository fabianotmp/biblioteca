<?php

namespace Fabziano\Biblioteca;

class Estante
{
    private array $itens = [];

    public function adicionarItem(Item $item): void
    {
        $this->itens[] = $item;
    }

    public function removerItem(Item $item): void
    {
        $this->itens = array_filter(
            $this->itens, 
            function($itemAtual) use ($item) {
                return $itemAtual !== $item;
            });
    }

    public function verificarItem(Item $item): bool
    {
        return in_array($item, $this->itens);
    }

    public function buscaritens(string $titulo): ?Item
    {
        foreach($this->itens as $item){
            if(str_contains(strtolower($item->getTitulo()), strtolower($titulo))){
                    return $item;
            }
        }
        return null;
    }

    public function listarDisponiveis(): array
    {
        return array_filter($this->itens, function($itemAtual){
            return $itemAtual->verificarDisponibilidade(); 
        });
    }
}