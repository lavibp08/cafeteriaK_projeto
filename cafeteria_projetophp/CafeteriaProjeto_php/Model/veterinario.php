<?php
    namespace Clinica\Projeto\model;

    class Veterinario{
        //Atributo é private = Encapsulamento
        private int $codigo;
        private string $nome;
        private string $telefone;
        private float $salario;
        private string $endereco;

        public function __construct(){
            $this->codigo   = 0;
            $this->nome     = "";
            $this->telefone = "";
            $this->salario  = 0;
            $this->endereco = ""; 
        }//fim do construtor

        public function __get(string $dado):mixed
        {
            return $this->dado;
        }//fim do get

        public function __set(string $variavel, string $novoDado):void
        {
            $this->variavel = $novoDado;
        }//fim do set

        public function imprimir():string
        {
            return "<br>Código: ".$this->codigo.
                   "<br>Nome: ".$this->nome.
                   "<br>Telefone: ".$this->telefone.
                   "<br>Salário: ".$this->salario.
                   "<br>Endereço: ".$this->endereco;
        }//fim do método imprimir
    }//fim da classe
?>