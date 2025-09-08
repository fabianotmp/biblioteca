<?php 

namespace Fabziano\Biblioteca;

 class Bibliotecario
{
    public function emprestarLivro(Usuario $usuario, Livro $livro, Estante $estante): bool
    {
        if(!$livro->verificarDisponibilidade()){
            return false;
        }

        if(!$usuario->podePegarLivro()){
            return false;
        }

        if(!$estante->verificarLivro($livro)){
            return false;
        }

        $livro->marcarComoEmprestado();
        $usuario->adicionarLivroEmprestado($livro);
        $estante->removerLivro($livro);
        
        return true;
    }
    
}