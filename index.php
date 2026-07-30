<?php
    namespace Projeto\ti23t;
   include('View\cabecalho.php');//acessando cabeçalho
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="css/style.css">
    <title>Página Inicial</title>
</head>
<body>
    <h1> Página Inicial </h1>
  
<h1>Animal</h1>

<div class="cards-container">

    <div class="card" style="width: 18rem;">
        ...
    </div>

    <div class="card" style="width: 18rem;">
        ...
    </div>

    <div class="card" style="width: 18rem;">
        ...
    </div>

    <div class="card" style="width: 18rem;">
        ...
    </div>

</div>

<br><br>

<h1>Veterinário</h1>

<div class="cards-container">

    <div class="card" style="width: 18rem;">
        ...
    </div>

    <div class="card" style="width: 18rem;">
        ...
    </div>

    <div class="card" style="width: 18rem;">
        ...
    </div>

    <div class="card" style="width: 18rem;">
        ...
    </div>

</div>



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
    <a href="View\Atualizar.php" class="btn btn-primary">Atualizar</a>
  </div>
</div>

  <div class="card" style="width: 18rem;">
  <img src="imagens_animal/Excluir.jpg" class="card-img-top" alt="...">
  <div class="card-body">
    <h5 class="card-title">Excluir Animal</h5>
    <p class="card-text">Exclua seu animal.</p>
    <a href="View\Excluir.php" class="btn btn-primary">Excluir</a>
  </div>
</div>

<br><br><h1>Veterinário</h1>

<!-- veterinario -->

    <div class="card" style="width: 18rem;">
  <img src="imagens_animal/vetCadastrar.webp" class="card-img-top" alt="...">
  <div class="card-body">
    <h5 class="card-title">Cadastrar Veterinário</h5>
    <p class="card-text">Cadastre o Veterinário.</p>
    <a href="View\CadastrarVeterinario.php" class="btn btn-primary">Cadastrar</a>
  </div>
</div>

  <div class="card" style="width: 18rem;">
  <img src="imagens_animal/vetConsultar.avif" class="card-img-top" alt="...">
  <div class="card-body">
    <h5 class="card-title">Consultar  Veterinário</h5>
    <p class="card-text">Consulte o Veterinário.</p>
    <a href="View\ConsultarVeterinario.php" class="btn btn-primary">Consultar</a>
  </div>
</div>

  <div class="card" style="width: 18rem;">
  <img src="imagens_animal/vetAtualizar.png" class="card-img-top" alt="...">
  <div class="card-body">
    <h5 class="card-title">Atualizar Veterinário</h5>
    <p class="card-text">Atualize o Veterinário.</p>
    <a href="View\AtualizarVeterinario.php" class="btn btn-primary">Atualizar</a>
  </div>
</div>

  <div class="card" style="width: 18rem;">
  <img src="imagens_animal/vetExcluir.png" class="card-img-top" alt="...">
  <div class="card-body">
    <h5 class="card-title">Excluir Veterinário</h5>
    <p class="card-text">Exclua o Veterinário.</p>
    <a href="View\ExcluirVeterinario.php" class="btn btn-primary">Excluir</a>
  </div>
</div>








<!-- Footer -->
<footer class="text-center text-lg-start bg-body-tertiary text-muted">
  <!-- Section: Social media -->
  <section class="d-flex justify-content-center justify-content-lg-between p-4 border-bottom">
    <!-- Left -->
    <div class="me-5 d-none d-lg-block">
      <span>Clinica Seu Animal</span>
    </div>
    <!-- Left -->

    <!-- Right -->
    <div>
      <a href="" class="me-4 text-reset">
        <i class="fab fa-facebook-f"></i>
      </a>
      <a href="" class="me-4 text-reset">
        <i class="fab fa-twitter"></i>
      </a>
      <a href="" class="me-4 text-reset">
        <i class="fab fa-google"></i>
      </a>
      <a href="" class="me-4 text-reset">
        <i class="fab fa-instagram"></i>
      </a>
      <a href="" class="me-4 text-reset">
        <i class="fab fa-linkedin"></i>
      </a>
      <a href="" class="me-4 text-reset">
        <i class="fab fa-github"></i>
      </a>
    </div>
    <!-- Right -->
  </section>
  <!-- Section: Social media -->

  <!-- Section: Links  -->
  <section class="">
    <div class="container text-center text-md-start mt-5">
      <!-- Grid row -->
      <div class="row mt-3">
        <!-- Grid column -->
        <div class="col-md-3 col-lg-4 col-xl-3 mx-auto mb-4">
          <!-- Content -->
          <h6 class="text-uppercase fw-bold mb-4">
            <i class="fas fa-gem me-3"></i>Company name
          </h6>
          <p>
            Here you can use rows and columns to organize your footer content. Lorem ipsum
            dolor sit amet, consectetur adipisicing elit.
          </p>
        </div>
        <!-- Grid column -->

        <!-- Grid column -->
        <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mb-4">
          <!-- Links -->
          <h6 class="text-uppercase fw-bold mb-4">
            Products
          </h6>
          <p>
            <a href="#!" class="text-reset">Angular</a>
          </p>
          <p>
            <a href="#!" class="text-reset">React</a>
          </p>
          <p>
            <a href="#!" class="text-reset">Vue</a>
          </p>
          <p>
            <a href="#!" class="text-reset">Laravel</a>
          </p>
        </div>
        <!-- Grid column -->

        <!-- Grid column -->
        <div class="col-md-3 col-lg-2 col-xl-2 mx-auto mb-4">
          <!-- Links -->
          <h6 class="text-uppercase fw-bold mb-4">
            Useful links
          </h6>
          <p>
            <a href="#!" class="text-reset">Pricing</a>
          </p>
          <p>
            <a href="#!" class="text-reset">Settings</a>
          </p>
          <p>
            <a href="#!" class="text-reset">Orders</a>
          </p>
          <p>
            <a href="#!" class="text-reset">Help</a>
          </p>
        </div>
        <!-- Grid column -->

        <!-- Grid column -->
        <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mb-md-0 mb-4">
          <!-- Links -->
          <h6 class="text-uppercase fw-bold mb-4">Consulta</h6>
          <p><i class="fas fa-home me-3"></i> SBC, Avenida vergueiro Br</p>
          <p>
            <i class="fas fa-envelope me-3"></i>
            info@example.com
          </p>
          <p><i class="fas fa-phone me-3"></i> + 01 234 567 88</p>
          <p><i class="fas fa-print me-3"></i> + 01 234 567 89</p>
        </div>
        <!-- Grid column -->
      </div>
      <!-- Grid row -->
    </div>
  </section>
  <!-- Section: Links  -->

  <!-- Copyright -->
  <div class="text-center p-4" style="background-color: rgba(0, 0, 0, 0.05);">
    © 2026 Copyright:
    <a class="text-reset fw-bold" href="https://mdbootstrap.com/">MDBootstrap.com</a>
  </div>
  <!-- Copyright -->
</footer>
<!-- Footer -->


</body>
</html>  