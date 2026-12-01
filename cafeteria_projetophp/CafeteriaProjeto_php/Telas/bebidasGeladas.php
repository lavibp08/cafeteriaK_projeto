<?php
    namespace Cafeteria\Projeto\Telas;

    require_once('../DAO/conexao.php');
    require_once('../DAO/geladas.php');//criar na Dao

    use Cafeteria\Projeto\DAO\Conexao;
    use Cafeteria\Projeto\DAO\geladas; //criar na DAO

    $conexao = new Conexao();
    $geladas = new geladas(); //criar na DAO
    $mensagem = "";
?>