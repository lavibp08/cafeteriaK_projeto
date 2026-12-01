<?php
    namespace Clinica\Projeto\DAO;
    use Clinica\Projeto\DAO\Conexao;

    class Excluir{
        function excluirVeterinario(Conexao $conexao, int $codigo){
            try{
                $conn   = $conexao->conectar();
                $sql    = "delete from veterinario where codigo = '$codigo'";
                $result = mysqli_query($conn, $sql);
                if($result){
                    return "<br><br>Excluído com sucesso!";
                } 
                return "<br><br>Não excluído!";
            }catch(Exception $erro){
                return "<br><br>Algo deu errado<br>$erro";
            }
        }//fim do excluir
    }//fim do excluir
?>