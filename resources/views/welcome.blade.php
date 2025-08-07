<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Transportes ACME S.A.</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- FontAwesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- Estilos personalizados -->
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">Transportes ACME S.A.</a>
  </div>
</nav>

<header id="heroSlider" class="carousel slide position-relative" data-bs-ride="carousel" style="height: 80vh; overflow: hidden;">
  <div class="carousel-inner h-100">

    <div class="carousel-item active h-100">
      <img src="{{ asset('asset/img/img1.jpeg') }}" class="d-block w-100 h-100 object-fit-cover" alt="Camión 1">
    </div>

    <div class="carousel-item h-100">
      <img src="{{ asset('asset/img/img2.jpg') }}" class="d-block w-100 h-100 object-fit-cover" alt="Camión 2">
    </div>

    <div class="carousel-item h-100">
      <img src="{{ asset('asset/img/img3.jpg') }}" class="d-block w-100 h-100 object-fit-cover" alt="Camión 3">
    </div>

   
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0, 0, 0, 0.6); z-index: 1;"></div>

  
    <div class="position-absolute top-50 start-50 translate-middle text-center text-white z-2">
      <h1 class="display-4 fw-bold">Bienvenidos a Transportes ACME S.A.</h1>
      <p class="lead">Líderes en transporte seguro y eficiente</p>
      <a href="{{ route('vehiculos.index') }}" class="btn btn-primary btn-lg m-2">Vehículos</a>
      <a href="{{ route('personas.index') }}" class="btn btn-outline-light btn-lg m-2">Personas</a>
    </div>
  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#heroSlider" data-bs-slide="prev">
    <span class="carousel-control-prev-icon bg-dark rounded-circle" aria-hidden="true"></span>
    <span class="visually-hidden">Anterior</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#heroSlider" data-bs-slide="next">
    <span class="carousel-control-next-icon bg-dark rounded-circle" aria-hidden="true"></span>
    <span class="visually-hidden">Siguiente</span>
  </button>
</header>

<section class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-5">Nuestros Servicios</h2>
    <div class="row g-4">
      <div class="col-md-4 text-center">
        <i class="fas fa-truck fa-3x text-primary mb-3"></i>
        <h5 class="fw-bold">Transporte terrestre</h5>
        <p>Rutas seguras, cobertura nacional e internacional.</p>
      </div>
      <div class="col-md-4 text-center">
        <i class="fas fa-user-tie fa-3x text-primary mb-3"></i>
        <h5 class="fw-bold">Conductores profesionales</h5>
        <p>Personal capacitado, con experiencia y certificación.</p>
      </div>
      <div class="col-md-4 text-center">
        <i class="fas fa-shield-alt fa-3x text-primary mb-3"></i>
        <h5 class="fw-bold">Seguridad garantizada</h5>
        <p>Monitoreo GPS, cumplimiento legal y seguros activos.</p>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-3 mt-5">
  &copy; {{ date('Y') }} Transportes ACME S.A. – Todos los derechos reservados.
</footer>

<!-- JS Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
