<?php
    namespace Projeto\ti23t\View;
    include('cabecalho.php');
    require_once('../Model/veterinario.php');
    require_once('../Control/VeterinarioControl.php');
    use  Projeto\ti23t\Model\Veterinario;
    use  Projeto\ti23t\Control\Control;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Veterinário</title>
</head>
<body>
    <h1>Cadastrar Veterinário</h1>
    <form method="POST">

        <label>Código: </label>
        <input type="number" name="codigo" id="codigo"/><br><br>

        <label>Nome: </label>
        <input type="text" name="nome" id="nome"/><br><br>

        <label>Telefone: </label>
        <input type="text" name="telefone" id="telefone"/><br><br>

        <label>Crmv: </label>
        <input type="text" name="crmv" id="crmv"/><br><br>
        
        <label>Endereço: </label>
        <input type="text" name="endereco" id="endereco"/><br><br>
        
        <label>Salario: </label>
        <input type="text" name="salario" id="salario"/><br><br>

        <label>Email: </label>
        <input type="text" name="email" id="email"/><br><br>


        <button type="submit">Cadastrar Veterinário
            <?php 
                session_start();    //session serve para coletar dados para outras telas 
                // Coletando os dados
                if(isset($_POST['codigo']))
                {
                $codigo          = $_POST['codigo'];
                $nome            = $_POST['nome'];
                $telefone        = $_POST['telefone'];
                $crmv            = $_POST['crmv'];
                $endereco        = $_POST['endereco'];
                $salario         = $_POST['salario'];
                $email           = $_POST['email'];
                //Passando no objeto Cliente
                $veterinario = new Veterinario($codigo, $nome, $telefone, $crmv, $endereco, $salario, $email);
                //A sessão pode ser utilizada para trasferir dados de uma tela para a outra 
                //trasnferindo o objeto todo
                $_SESSION['veterinario']  = $veterinario;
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