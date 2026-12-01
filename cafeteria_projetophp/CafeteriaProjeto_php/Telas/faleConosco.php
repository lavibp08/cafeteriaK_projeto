<?php
    namespace Cafeteria\Projeto\Telas;

    require_once('../DAO/conexao.php');
    require_once('../DAO/contato.php');//criar na DAO

    use Cafeteria\Projeto\DAO\Conexao;
    use Cafeteria\Projeto\DAO\contato;//criar na DAO

    $conexao = new Conexao();
    $quentes = new contato();//criar na DAO
    $mensagem = "";
?>