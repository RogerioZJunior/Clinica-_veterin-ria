<?php
    namespace Projeto\ti23t\Control;//conectar os arquivos
    require_once('../Model/Cliente.php');//acessar o conteudo do arquivo
    use Projeto\ti23t\Model\Clinica;//acessar e indicar a classe e seus metodos

    class Control{
        private Animal $animal;

        public function __construct(Clinica $animal){
            $this->animal = $animal;//cadastrar cliente
        }//fim do contrutor

        //consultar
        public function consultarAnimal(): string
        {
            return "código: "                 .$this->animal->codigo.
                   "<br>Nome:"                .$this->animal->nome.
                   "<br>Tutor:"               .$this->animal->tutor.
                   "<br>Raça:"                .$this->animal->raca.
                   "<br>Peso:"                .$this->animal->peso.
                   "<br>Cor:"                 .$this->animal->cor.
                   "<br>Idade :"              .$this->animal->idade;
        }//fim do método

        public function atualizarNome(string $nome):string
        {
            $this->cliente->nome = $nome;
            return  "$nome, atualizado com sucesso!";
        }// fim do nome

         public function atualizarEndereco(string $endereco):string
        {
        
            $this->cliente->endereco = $endereco;
            return "$endereco, atualizado com sucesso!";
        }//fim do endereço

          public function atualizarTelefone(string $telefone):string
        {
            $this->cliente->telefone = $telefone;
            return "$telefone, atualizado com sucesso!";  
        }//fim do telefone

        
          public function atualizarData(string $data):string
        {
                $this->cliente->data = $data;
                return "Data De Nascimento, atualizado com sucesso!";
        }//fim do Data

        public function excluir():int
        {
            $cod = $this->cliente->codigo; 
            $this->cliente->codigo            = 0;
            $this->cliente->nome              = "";
            $this->cliente->telefone          = "";
            $this->cliente->endereco          = "";
            $this->cliente->dataDeNascimento  = "";
            return 1;
        }// fim do excluir

    }//fim da classe Control
?>