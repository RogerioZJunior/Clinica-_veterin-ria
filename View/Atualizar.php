<?php
   namespace Projeto\ti23t\View;
    include('cabecalho.php');
    require_once('../Model/Clinica.php');
    require_once('../Control/ClinicaControl.php');
    use  Projeto\ti23t\Model\Animal;
    use  Projeto\ti23t\Control\Control;

    session_start();
    //coletar o objeto
    $animalRecuperado = $_SESSION['animal'];
    $controle = new Control($animalRecuperado);//para acessar metodos de atualização
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atualizar Animal</title>
</head>
<body>
    <h1>Atualizar Animal</h1>
    <form method="POST">

        <label>Código: </label>
        <input type="number" name="codigo" id="codigo" value="<?php echo $animalRecuperado->codigo;?>">  <br>
 
        <label>Nome: </label>
        <input type="text" name="nome" id="nome" value="<?php echo $animalRecuperado->nome;?>">  <br>
        
        <label>Tutor: </label>
        <input type="text" name="tutor" id="tutor" value="<?php echo $animalRecuperado->tutor;?>">  <br>

        <label>Raça: </label>
        <input type="text" name="raca" id="raca" value="<?php echo $animalRecuperado->raca;?>">  <br>
     
        <label>Peso: </label>
        <input type="text" name="peso" id="peso" value="<?php echo $animalRecuperado->peso;?>">  <br>

        <label>Sexo: </label>
        <input type="text" name="sexo" id="sexo" value="<?php echo $animalRecuperado->sexo;?>">  <br>
        
        <label>Cor: </label>
        <input type="text" name="cor" id="cor" value="<?php echo $animalRecuperado->cor;?>">  <br>
     
        <label>Idade: </label>
        <input type="text" name="idade" id="idade" value="<?php echo $animalRecuperado->idade;?>">  <br>

        <button  type="submit">Atualizar
            <?php
                $resultadoNome       =    $controle->atualizarNome($_POST['nome']);
                $resultadoTutor      =    $controle->atualizarTutor($_POST['tutor']);
                $resultadoRaca       =    $controle->atualizarRaca($_POST['raca']);
                $resultadoPeso       =    $controle->atualizarPeso($_POST['peso']);
                $resultadoSexo       =    $controle->atualizarSexo($_POST['sexo']);
                $resultadoCor        =    $controle->atualizarCor( $_POST['cor']);
                $resultadoIdade      =    $controle->atualizarIdade( $_POST['idade']);
            ?>
        </button>
    </form>    
    <?php
        echo $resultadoNome."<br>".$resultadoTutor."<br>".$resultadoRaca."<br>".$resultadoPeso."<br>".$resultadoSexo."<br>".$resultadoCor."<br>".$resultadoIdade."<br>";


    ?>
        <br>
     <a href="../index.php"><button>Voltar</button></a>
</body>
</html>