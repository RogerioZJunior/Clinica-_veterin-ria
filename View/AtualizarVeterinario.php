<?php
   namespace Projeto\ti23t\View;
    include('cabecalho.php');
    require_once('../Model/Veterinario.php');
    require_once('../Control/VeterinarioControl.php');
    use  Projeto\ti23t\Model\Veterinario;
    use  Projeto\ti23t\Control\Control;

    session_start();
    //coletar o objeto
    $veterinarioRecuperado = $_SESSION['veterinario'];
    $controle = new Control($veterinarioRecuperado);//para acessar metodos de atualização
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atualizar Veterinário</title>
</head>
<body>
    <h1>Atualizar Veterinário</h1>
    <form method="POST">

        <label>Código: </label>
        <input type="number" name="codigo" id="codigo" value="<?php echo $veterinarioRecuperado->codigo;?>">  <br>
 
        <label>Nome: </label>
        <input type="text" name="nome" id="nome" value="<?php echo $veterinarioRecuperado->nome;?>">  <br>
        
        <label>Telefone: </label>
        <input type="text" name="telefone" id="telefone" value="<?php echo $veterinarioRecuperado->telefone;?>">  <br>

        <label>Crmv: </label>
        <input type="text" name="crmv" id="crmv" value="<?php echo $veterinarioRecuperado->crmv;?>">  <br>
     
        <label>Endereço: </label>
        <input type="text" name="endereco" id="endereco" value="<?php echo $veterinarioRecuperado->enddereco;?>">  <br>

        <label>Salário: </label>
        <input type="text" name="salario" id="salario" value="<?php echo $veterinarioRecuperado->salario;?>">  <br>
        
        <label>Email: </label>
        <input type="text" name="email" id="email" value="<?php echo $veterinarioRecuperado->email;?>">  <br>

        <button  type="submit">Atualizar
            <?php
                $resultadoNome          =    $controle->atualizarNome($_POST['nome']);
                $resultadoTelefone      =    $controle->atualizarTelefone($_POST['telefone']);
                $resultadoCrmv          =    $controle->atualizarCrmv($_POST['crmv']);
                $resultadoEndereco      =    $controle->atualizarEndereco($_POST['endereco']);
                $resultadoSalario       =    $controle->atualizarSalario($_POST['salario']);
                $resultadoEmail         =    $controle->atualizarEmail( $_POST['email']);
            ?>
        </button>
    </form>    
    <?php
        echo $resultadoNome."<br>".$resultadoTelefone."<br>".$resultadoCrmv."<br>".$resultadoEndereco."<br>".$resultadoSalario."<br>".$resultadoEmail."<br>";


    ?>
        <br>
     <a href="../index.php"><button>Voltar</button></a>
</body>
</html>