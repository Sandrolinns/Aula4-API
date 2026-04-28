<?php

/*************************************************************************

     Objetivo: Inserir e Listar dados de Livros no Banco de Dados

     Data: 14/07/2025

     Autor: Marcel

 *************************************************************************/

require_once('bd/conexaoMYSQL.php');

function inserir($arrayCliente)
{
    $sql = "insert into tbl_livro

           (

               title,

               subtitle,

               isbn,

               price,

               image

           )

           values

           (

               '" . $arrayCliente['title'] . "',

               '" . $arrayCliente['subtitle'] . "',

               '" . $arrayCliente['isbn'] . "',

               '" . $arrayCliente['price'] . "',

               '" . $arrayCliente['image'] . "'

             )

        ";

    $conexao = conexaoMysql();

    if (mysqli_query($conexao, $sql))

        return true;

    else

        return false;
}

function listar()
{
    $sql = "select * from tbl_livro";

    $conexao = conexaoMysql();

    $rsLivros = mysqli_query($conexao, $sql);

    while ($livros = mysqli_fetch_assoc($rsLivros)) {

        $arrayLivros[] = $livros;
    }

    $livros = '{"books": ' . json_encode($arrayLivros) . '}';

    return $livros;
}
