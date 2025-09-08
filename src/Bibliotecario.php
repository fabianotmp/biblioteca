<?php

namespace Fabziano\Biblioteca;

use Exception;

class Bibliotecario
{
    public static function emprestarLivro(Usuario $usuario, Item $item, Estante $estante): bool
    {
        if (!$item->verificarDisponibilidade()) {
            throw new Exception("O livro não esta disponível");
            return false;
        }

        if (!$usuario->podePegarItem()) {
            throw new Exception("Limite de livros atingido");
            return false;
        }

        if (!$estante->verificarItem($item)) {
            throw new Exception("Livro NÃO encontrado");
            return false;
        }

        $item->marcarComoEmprestado();
        $usuario->adicionarItemEmprestado($item);
        $estante->removerItem($item);
        return true;
    }

    public static function devolverLivro(Usuario $usuario, Livro $item, Estante $estante): bool
    {
        if ($item->verificarDisponibilidade()) {
            throw new Exception("Este livro não foi emprestado");
            return false;
        }

        if ($estante->verificarItem($item)) {
            throw new Exception("Este livro já esta na estante");
            return false;
        }

        if (!in_array($item, $usuario->listarItensEmprestado())) {
            throw new Exception("Este livro não foi emprestado para este usuário");
            return false;
        }

        $item->marcarComoDevolvido();
        $usuario->removerItemEmprestado($item);
        $estante->adicionarItem($item);
        return true;
    }
}
