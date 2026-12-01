<?php
    namespace Clinica\Projeto\Telas;

    require_once('../DAO/conexao.php');
    require_once('../DAO/excluir.php');

    use Clinica\Projeto\DAO\Conexao;
    use Clinica\Projeto\DAO\Excluir;

    $conexao = new Conexao();
    $excluir = new Excluir();
    $mensagem = "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excluir Veterinário</title>
</head>
<body>
    <?php include('../componentes/cabecalho.php'); ?>
    <h1>Excluir Veterinário</h1>
    <form method="POST">
        <label>Informa o código: </label>
        <input type="text" name="codigo" id="codigo"/><br><br>

        <button type="submit">Excluir
            <?php
                if(isset($_POST['codigo'])){
                    $codigo = $_POST['codigo'];
                    $mensagem = $excluir->excluirVeterinario($conexao, $codigo);
                }
            ?>
        </button>
    </form>
    <br><br>
    <?php
        if(isset($_POST['codigo'])){
            echo $mensagem;
        }else{
            echo "Preencha o código";
        }
    ?>
    <button><a href="../index.php">Voltar</a></button>
</body>
</html>