<?php
    namespace Cafeteria\Projeto\Telas;

    require_once('../DAO/conexao.php');
    require_once('../DAO/freebies.php');//criar na DAO

    use Cafeteria\Projeto\DAO\Conexao;
    use Cafeteria\Projeto\DAO\freebies;//criar na DAO

    $conexao = new Conexao();
    $atualizar = new freebies();//criar na DAO
    $mensagem = "";
?>