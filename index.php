<!doctype html>
<html lang="Pt-br">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>NexusTech</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
  <?php
  include("templates/header.php");
  ?>

  <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="img/banner1.png" class="d-block w-100" alt="...">
      </div>
      <div class="carousel-item">
        <img src="img/banner2.png" class="d-block w-100" alt="...">
      </div>
      <div class="carousel-item">
        <img src="img/banner3.png" class="d-block w-100" alt="...">
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>


  <section class="py-5 bg-light">
    <div class="container">
      <div class="row g-4 text-center">


        <div class="col-md-4">
          <div class="p-4 bg-white rounded shadow-sm border-top border-4" style="border-color: #011657 !important;">
            <div class="fs-1 text-dark mb-2"><i class="bi bi-truck"></i></div>
            <h5 class="fw-bold text-dark">Frete Turbo</h5>
            <p class="text-muted small mb-0">Envio expresso para todo o Brasil com embalagem protegida para o seu hardware.</p>
          </div>
        </div>


        <div class="col-md-4">
          <div class="p-4 bg-white rounded shadow-sm border-top border-4" style="border-color: #011657 !important;">
            <div class="fs-1 text-dark mb-2"><i class="bi bi-percent"></i></div>
            <h5 class="fw-bold text-dark">Ofertas Lendárias</h5>
            <p class="text-muted small mb-0">Preços imbatíveis em jogos, periféricos e setups completos com desconto no Pix.</p>
          </div>
        </div>


        <div class="col-md-4">
          <div class="p-4 bg-white rounded shadow-sm border-top border-4" style="border-color: #011657 !important;">
            <div class="fs-1 text-dark mb-2"><i class="bi bi-headset"></i></div>
            <h5 class="fw-bold text-dark">Suporte Especializado</h5>
            <p class="text-muted small mb-0">Atendimento de gamer para gamer para te ajudar a montar a máquina dos seus sonhos.</p>
          </div>
        </div>

      </div>
    </div>
  </section>






  <?php
  include("templates/footer.php");
  ?>

</body>

</html>