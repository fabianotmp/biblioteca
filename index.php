<?php

require_once 'vendor/autoload.php';

use Fabziano\Biblioteca\Aluno;
use \Fabziano\Biblioteca\Livro;
use \Fabziano\Biblioteca\Estante;
use Fabziano\Biblioteca\Professor;
use Fabziano\Biblioteca\Visitante;

$livro1 = new Livro('Vidas Secas', 'Graciliano Ramos');
$livro2 = new Livro('Harry Potter', 'JK');
$livro3 = new Livro('Dom Casmurro', 'Machado de Assis');

$estante = new Estante;

$livro1->receber();
$livro2->receber();

$estante->adicionarLivro($livro1);
$estante->adicionarLivro($livro2);
$estante->adicionarLivro($livro3);


$usuario = new Aluno('Fabiano');
$usuario2 = new Visitante('Lethicia');

$usuario2->pegarLivro($livro1);
$usuario2->pegarLivro($livro2);

echo '<pre>';
var_dump($usuario2->listarLivrosEmprestado());