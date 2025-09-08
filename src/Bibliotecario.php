<?php

namespace Fabziano\Biblioteca;

use Exception;

class Bibliotecario
{
    public static function emprestarLivro(Usuario $usuario, Livro $livro, Estante $estante): bool
    {
        if (!$livro->verificarDisponibilidade()) {
            throw new Exception("O livro não esta disponível");
            return false;
        }

        if (!$usuario->podePegarLivro()) {
            throw new Exception("Limite de livros atingido");
            return false;
        }

        if (!$estante->verificarLivro($livro)) {
            throw new Exception("Livro NÃO encontrado");
            return false;
        }

        $livro->marcarComoEmprestado();
        $usuario->adicionarLivroEmprestado($livro);
        $estante->removerLivro($livro);
        return true;
    }

    public static function devolverLivro(Usuario $usuario, Livro $livro, Estante $estante): bool
    {
        if ($livro->verificarDisponibilidade()) {
            throw new Exception("Este livro não foi emprestado");
            return false;
        }

        if ($estante->verificarLivro($livro)) {
            throw new Exception("Este livro já esta na estante");
            return false;
        }

        if (!in_array($livro, $usuario->listarLivrosEmprestado())) {
            throw new Exception("Este livro não foi emprestado para este usuário");
            return false;
        }

        $livro->marcarComoDevolvido();
        $usuario->removerLivroEmprestado($livro);
        $estante->adicionarLivro($livro);
        return true;
    }
}
