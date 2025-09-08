<?php

require_once 'vendor/autoload.php';

use \Fabziano\Biblioteca\Livro;
use \Fabziano\Biblioteca\Aluno;
use Fabziano\Biblioteca\Bibliotecario;
use Fabziano\Biblioteca\Estante;
use Fabziano\Biblioteca\Professor;

$estante = new Estante();

$aluno = new Aluno('Fabiano');
$aluno2 = new Professor('Lethicia');

$livro1 = new Livro('Vidas Secas', 'Graciliano Ramos');
$livro2 = new Livro('Harry Potter', 'JK');
$livro3 = new Livro('Dom Casmurro', 'Machado de Assis');
$livro3 = new Livro('Guia do Mochilheiro das Galaxias', 'Douglas Adams');

$estante->adicionarLivro($livro1);
$estante->adicionarLivro($livro2);
$estante->adicionarLivro($livro3);
$estante->adicionarLivro($livro4);
try{
    Bibliotecario::emprestarLivro($aluno2, $livro1, $estante);
    Bibliotecario::emprestarLivro($aluno2, $livro2, $estante);
    Bibliotecario::emprestarLivro($aluno2, $livro3, $estante);
    Bibliotecario::emprestarLivro($aluno2, $livro4, $estante);


}catch(Exception $e){
    echo 'Erro: ' . $e->getMessage() . '<br>';
}

