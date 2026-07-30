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
    $controle = new Control($veterinarioRecuperado);
  
   
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultar Veterinário</title>
</head>
<body>
    <h1>Consultar Veterinário</h1>
    <?php    
        //chamando o método de consulta
        echo $controle->consultarVeterinario();
    ?>
    <br><br>
    <a href="../index.php"><button>Voltar</button></a>
</body>
</html>