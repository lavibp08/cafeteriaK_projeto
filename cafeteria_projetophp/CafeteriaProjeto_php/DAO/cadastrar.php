<?php
    namespace Clinica\Projeto\DAO;
    use Clinica\Projeto\DAO\Conexao;

    class Cadastrar{
        public function cadastrarVeterinario(Conexao $conexao,
                                             string $nome,
                                             string $telefone,
                                             float $salario,
                                             string $endereco)
        {
            try{
                $conn   = $conexao->conectar();//Conectando com o BD
                $sql    = "Insert into veterinario(codigo, nome, telefone, salario, endereco) 
                         values('','$nome','$telefone','$salario','$endereco')";//Comando para o BD
                $result = mysqli_query($conn,$sql);//Executar 

                //Avisar o usuário
                if($result){
                    return "<br><br>Cadastrado com sucesso!";
                }
                return "<br><br>Não Cadastrado";
            }catch(Exception $erro){
                echo "<br><br>Algo deu errado!<br><br>$erro";
            }
        }//fim do método cadastrar



    }//fim da cadastrar
?>