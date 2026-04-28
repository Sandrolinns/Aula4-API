<?php

/*************************************************************************

    Objetivo: Arquivo para configurar a conexão com o Banco de Dados MySQL

    Data: 11/07/2025

    Autor: Marcel

 *************************************************************************/

function conexaoMysql()
{
    $server   = (string) "127.0.0.1";

    $user     = (string) "root";

    $password = (string) "Sl@95130921";

    $database = (string) "db_livraria_cogna";

    if ($conexao = mysqli_connect($server, $user, $password, $database))
        return $conexao;

    else {
        echo ("ERRO_CONEXAO_BD");
        return false;
    }
}
