<?php
    namespace Projeto\ti23t;
   include('View\cabecalho.php');//acessando cabeçalho
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Inicial</title>
</head>
<body>
    <h1> Página Inicial </h1>
    <div class="card" style="width: 18rem;">
  <img src="imagens_animal/Cadastrar.jpg" class="card-img-top" alt="...">
  <div class="card-body">
    <h5 class="card-title">Cadastrar Animal</h5>
    <p class="card-text">Cadastre seu animal.</p>
    <a href="View\Cadastrar.php" class="btn btn-primary">Cadastrar</a>
  </div>
</div>

  <div class="card" style="width: 18rem;">
  <img src="imagens_animal/Consultar.jpg" class="card-img-top" alt="...">
  <div class="card-body">
    <h5 class="card-title">Consultar seu Animal</h5>
    <p class="card-text">Consulte seu animal.</p>
    <a href="View\Consultar.php" class="btn btn-primary">Consultar</a>
  </div>
</div>

  <div class="card" style="width: 18rem;">
  <img src="imagens_animal/atualizar.jpg" class="card-img-top" alt="...">
  <div class="card-body">
    <h5 class="card-title">Atualizar Animal</h5>
    <p class="card-text">Atualize seu animal.</p>
    <a href="View\Cadastrar.php" class="btn btn-primary">Atualizar</a>
  </div>
</div>

  <div class="card" style="width: 18rem;">
  <img src="imagens_animal/Excluir.jpg" class="card-img-top" alt="...">
  <div class="card-body">
    <h5 class="card-title">Excluir Animal</h5>
    <p class="card-text">Exclua seu animal.</p>
    <a href="View\Cadastrar.php" class="btn btn-primary">Excluir</a>
  </div>
</div>

</body>
</html>  