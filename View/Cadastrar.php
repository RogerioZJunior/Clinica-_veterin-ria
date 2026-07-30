<?php
    namespace Projeto\ti23t\View;
    include('cabecalho.php');
    require_once('../Model/Clinica.php');
    require_once('../Control/ClinicaControl.php');
    use  Projeto\ti23t\Model\Animal;
    use  Projeto\ti23t\Control\Control;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Animal</title>
</head>
<body>
    <h1>Cadastrar Animal</h1>
    <form method="POST">

        <label>Código: </label>
        <input type="number" name="codigo" id="codigo"/><br><br>

        <label>Nome: </label>
        <input type="text" name="nome" id="nome"/><br><br>

        <label>Tutor: </label>
        <input type="text" name="tutor" id="tutor"/><br><br>

        <label>Raça: </label>
        <input type="text" name="raca" id="raca"/><br><br>
        
        <label>Peso: </label>
        <input type="text" name="peso" id="peso"/><br><br>
        
        <label>Sexo: </label>
        <input type="text" name="sexo" id="sexo"/><br><br>

        <label>Cor: </label>
        <input type="text" name="cor" id="cor"/><br><br>

        <label>Idade: </label>
        <input type="text" name="idade" id="idade"/><br><br>

        <button type="submit">Cadastrar Animal
            <?php 
                session_start();    //session serve para coletar dados para outras telas 
                // Coletando os dados
                if(isset($_POST['codigo']))
                {
                $codigo          = $_POST['codigo'];
                $nome            = $_POST['nome'];
                $tutor           = $_POST['tutor'];
                $raca            = $_POST['raca'];
                $peso            = $_POST['peso'];
                $sexo            = $_POST['sexo'];
                $cor             = $_POST['cor'];
                $idade           = $_POST['idade'];
                //Passando no objeto Cliente
                $animal = new Animal($codigo, $nome, $tutor, $raca, $peso, $sexo, $cor, $idade);
                //A sessão pode ser utilizada para trasferir dados de uma tela para a outra 
                //trasnferindo o objeto todo
                $_SESSION['animal']  = $animal;
                }
               
            ?> 
        </button>
    </form>
    <br>
    <?php 
        if(isset($_POST{'codigo'}))
        {
        echo "Cadastrado com sucesso!";
        }
        else
        {
            echo "Preencha os campos!";
        }
        
    ?>
    <br>
    <a href="../index.php"><button>Voltar</button></a>
</body>
</html>