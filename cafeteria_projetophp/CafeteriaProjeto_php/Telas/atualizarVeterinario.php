<?php
    namespace CafeteriaK\Projeto\Telas;

    require_once('../DAO/conexao.php');
    require_once('../DAO/atualizar.php');

    use CafeteriaK\Projeto\DAO\Conexao;
    use CafeteriaK\Projeto\DAO\cliente;

    $conexao = new Conexao();
    $atualizar = new atualizar();
    $mensagem = "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atualizar Veterinário</title>
</head>
<body>
    <?php include('../componentes/cabecalho.php'); ?>
    <h1>Atualizar Veterinário</h1>
    <form method="POST">
        <label>Código: </label>
        <input type="text" name="codigo" id="codigo"/><br><br>

        <label>Escolha uma das opções abaixo: </label>
        <select name="campo" id="campo">
            <option value="nome">Nome</option>
            <option value="telefone">Telefone</option>
            <option value="salario">Salário</option>
            <option value="endereco">Endereço</option>
        </select><br><br>

        <label>Novo Dado: </label>
        <input type="text" name="novoDado" id="novoDado"/><br><br>

        <button>Atualizar
            <?php 
                if(isset($_POST['codigo'])){
                    $codigo   = $_POST['codigo'];
                    $campo    = $_POST['campo'];
                    $novoDado = $_POST['novoDado'];

                    $mensagem = $atualizar->atualizarVeterinario($conexao, 
                                                                $codigo, 
                                                                $campo, 
                                                                $novoDado);
                }
            ?>
        </button>
    </form>
    <?php 
        if(isset($_POST['codigo'])){
            echo $mensagem;
        }else{
            echo "Preencha os campos!";
        }
    ?>
    <br><br>
    <button><a href="../index.php">Voltar</a></button>
</body>
</html>