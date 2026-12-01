<?php
    namespace Cafeteria\Projeto\Telas;

    require_once('../DAO/conexao.php');
    require_once('../DAO/doces.php');//criar na DAO

    use Cafeteria\Projeto\DAO\Conexao;
    use Cafeteria\Projeto\DAO\doces;//criar na DAO

    $conexao = new Conexao();
    $atualizar = new doces();//criar na DAO
    $mensagem = "";
?>
