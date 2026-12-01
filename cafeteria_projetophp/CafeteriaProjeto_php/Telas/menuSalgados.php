<?php
    namespace Cafeteria\Projeto\Telas;

    require_once('../DAO/conexao.php');
    require_once('../DAO/salgados.php');//criar na DAO

    use Cafeteria\Projeto\DAO\Conexao;
    use Cafeteria\Projeto\DAO\salgados;//criar na DAO

    $conexao = new Conexao();
    $atualizar = new salgados();//criar DAO
    $mensagem = "";
?>