<?php
    namespace Projeto\ti23t\Control;//conectar os arquivos
    require_once('../Model/Clinica.php');//acessar o conteudo do arquivo
    use Projeto\ti23t\Model\Animal;//acessar e indicar a classe e seus metodos

    class Control{
        private Animal $animal;

        public function __construct(Animal $animal){
            $this->animal = $animal;//cadastrar animal
        }//fim do contrutor

        //consultar
        public function consultarAnimal(): string
        {
            return "código: "                 .$this->animal->codigo.
                   "<br>Nome:"                .$this->animal->nome.
                   "<br>Tutor:"               .$this->animal->tutor.
                   "<br>Raça:"                .$this->animal->raca.
                   "<br>Peso:"                .$this->animal->peso.
                   "<br>Sexo:"                .$this->animal->sexo.
                   "<br>Cor:"                 .$this->animal->cor.
                   "<br>Idade :"              .$this->animal->idade;
        }//fim do método

        public function atualizarNome(string $nome):string
        {
            $this->animal->nome = $nome;
            return  "$nome, atualizado com sucesso!";
        }// fim do nome

         public function atualizarTutor(string $tutor):string
        {
            $this->animal->tutor = $tutor;
            return "tutor, atualizado com sucesso!";
        }//fim do tutor

          public function atualizarRaca(string $raca):string
        {
            $this->animal->raca = $raca;
            return "$raca, atualizada com sucesso!";  
        }//fim da raça

          public function atualizarPeso(string $Peso):string
        {
            $this->animal->peso = $peso;
            return "$peso, atualizado com sucesso!";  
        }//fim da peso

          public function atualizarSexo(string $sexo):string
        {
            $this->animal->sexo = $sexo;
            return "$sexo, atualizado com sucesso!";  
        }//fim da sexo

           public function atualizarCor(string $cor):string
        {
            $this->animal->cor = $cor;
            return "$cor, atualizada com sucesso!";  
        }//fim da cor

          public function atualizarIdade(string $data):string
        {
                $this->animal->data = $data;
                return "Idade, atualizada com sucesso!";
        }//fim do Data

        public function excluir():int
        {
            $cod = $this->animal->codigo; 
            $this->animal->codigo           = 0;
            $this->animal->nome             = "";
            $this->animal->tutor            = "";
            $this->animal->raca             = "";
            $this->animal->peso             = "";
            $this->animal->sexo             = "";
            $this->animal->cor              = "";
            $this->animal->idade            = "";
            return 1;
        }// fim do excluir

    }//fim da classe Control
?>