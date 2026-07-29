<?php
   namespace Projeto\ti23t\View;
    include('cabecalho.php');
    require_once('../Model/Clinica.php');
    require_once('../Control/ClinicaControl.php');
    use  Projeto\ti23t\Model\Animal;
    use  Projeto\ti23t\Control\Control;
    //inicia sessão 
    session_start();
    //coletar o objeto
    $animalRecuperado = $_SESSION['animal'];
    $controle = new Control($animalRecuperado);//para acessar metodos de atualização
    $resultado = 0;//instanciando o valor inicial
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excluir Animal</title>
</head>
<body>
    <h1>Excluir Animal</h1>
        <?php echo "Deseja excluir o Animal :".$animalRecuperado->codigo."?" ?>
        <form method="POST">
            <button type="submit"> Excluir
               <?php
                $resultado = $controle->excluir();
                ?>
            </button>
        </form>
        <?php
           if($resultado = 1)
           { 
            echo "Excluido com sucesso!";
           }
           else
           {
            echo "Aperte o botão para confirmar a exclusão!";
           }
        ?>  
        <br>
     <a href="../index.php"><button>Voltar</button></a>
</body>
</html>