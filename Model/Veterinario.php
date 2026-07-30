<?php 
    namespace Projeto\ti23t\Model;

    class Veterinario{
        //Encapsulamento : definir as variaveis como privete
        private int         $codigo;
        private string      $nome;
        private string      $telefone;
        private string      $crmv;
        private string      $endereco;
        private string      $salario;
        private string      $email;

        //primeira coisa: Criar um Construtor
        public function __construct(int $codigo, string $nome,string $telefone, string $crmv, string $endereco, string $salario, string $email)
        {
            $this->codigo           = $codigo;
            $this->nome             = $nome;
            $this->telefone         = $telefone;
            $this->crmv             = $crmv;
            $this->endereco         = $endereco;
            $this->salario          = $salario;
            $this->email            = $email;
        }//fim do construtor ->CADASTRAR
        //GET
        public function __get(string $dados):mixed
        {
            return $this->$dados;
        }//fim do get

        //SET
         public function __set(string $variavel, string $novoDado):void
        {
            $this->$variavel =$novoDado;
        }//fim do set

    }//fim da classe 

?>