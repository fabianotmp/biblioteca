<?php

require_once 'vendor/autoload.php';

use \Fabziano\Biblioteca\Livro;
use \Fabziano\Biblioteca\Revista;
use \Fabziano\Biblioteca\Aluno;
use Fabziano\Biblioteca\Bibliotecario;
use Fabziano\Biblioteca\Estante;
use Fabziano\Biblioteca\Professor;

$estante = new Estante();

$aluno = new Aluno('Fabiano');
$professor = new Professor('Lethicia');

$livro1 = new Livro('Vidas Secas', 'Graciliano Ramos');
$livro2 = new Livro('Harry Potter', 'JK');
$revista1 = new Revista('CARAS', 23);
$revista2 = new Revista('VEJA', 20);

$estante->adicionarItem($livro1);
$estante->adicionarItem($livro2);
$estante->adicionarItem($revista1);
$estante->adicionarItem($revista2);

echo '<pre>';


try{
    Bibliotecario::emprestarLivro($aluno, $livro1, $estante);
    Bibliotecario::emprestarLivro($professor, $livro2, $estante);
    Bibliotecario::emprestarLivro($professor, $revista1, $estante);
    Bibliotecario::emprestarLivro($professor, $revista2, $estante);


}catch(Exception $e){
    echo 'Erro: ' . $e->getMessage() . '<br>';
}

echo "<hr>";

var_dump($aluno->listarItensEmprestado());
echo "<hr>";
var_dump($professor->listarItensEmprestado());

