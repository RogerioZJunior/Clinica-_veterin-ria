<?php
   namespace Projeto\ti23t\View;
    include('cabecalho.php');
    require_once('../Model/Veterinario.php');
    require_once('../Control/VeterinarioControl.php');
    use  Projeto\ti23t\Model\Veterinario;
    use  Projeto\ti23t\Control\Control;
    //inicia sessão 
    session_start();
    //coletar o objeto
    $veterinarioRecuperado = $_SESSION['veterinario'];
    $controle = new Control($veterinarioRecuperado);//para acessar metodos de atualização
    $resultado = 0;//instanciando o valor inicial
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excluir Veterinário</title>
</head>
<body>
    <h1>Excluir Veterinário</h1>
        <?php echo "Deseja excluir o Veterinário:".$veterinarioRecuperado->codigo."?" ?>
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