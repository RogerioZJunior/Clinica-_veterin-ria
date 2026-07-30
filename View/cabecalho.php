<?php 
    namespace Projeto\ti23t\View;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="../index.php">Clinica seu Animal</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
        </li>
        <li class="nav-item">
        </li> 
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            opções 
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="../View/Cadastrar.php">Cadastrar Animal</a></li>
            <li><a class="dropdown-item" href="../View/Consultar.php">Consultar Animal</a></li>
            <li><a class="dropdown-item" href="../View/Atualizar.php">Atualizar Animal</a></li>
            <li><a class="dropdown-item" href="../View/Excluir.php">Excluir Animal</a></li>
             <li><hr class="dropdown-divider"></li>
             <li><a class="dropdown-item" href="../View/CadastrarVeterinario.php">Cadastrar Veterinário</a></li>
             <li><a class="dropdown-item" href="../View/ConsultarVeterinario.php">Consultar Veterinário</a></li>
             <li><a class="dropdown-item" href="../View/AtualizarVeterinario.php">Atualizar Veterinário</a></li>
             <li><a class="dropdown-item" href="../View/ExcluirVeterinario.php">Excluir Veterinário</a></li>
          </ul>
        </li>
        <li class="nav-item">
      
        </li>
      </ul>
    </div>
  </div>
</nav>



</body>
</html>