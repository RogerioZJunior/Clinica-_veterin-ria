<?php 
    namespace Projeto\ti23t\Model;

    class Animal{
        //Encapsulamento : definir as variaveis como privete
        private int         $codigo;
        private string      $nome;
        private string      $tutor;
        private string      $raca;
        private string      $peso;
        private string      $sexo;
        private string      $cor;
        private string      $idade;

        //primeira coisa: Criar um Construtor
        public function __construct(int $codigo, string $nome,string $tutor, string $raca, string $peso, string $sexo, string $cor, string $idade)
        {
            $this->codigo           = $codigo;
            $this->nome             = $nome;
            $this->tutor            = $tutor;
            $this->raca             = $raca;
            $this->peso             = $peso;
            $this->sexo             = $sexo;
            $this->cor              = $cor;
            $this->idade            = $idade;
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