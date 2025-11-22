<?php
// Ejemplo de lógica PHP al inicio (opcional)
session_start();

// Si el usuario ya inició sesión, puedes redirigirlo
// if (isset($_SESSION['usuario'])) {
//   header('Location: dashboard.php');
//   exit();
// }
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Mi Página con Bootstrap</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="styles.css" />
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="#">MiWeb</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="#inicio">INICIO</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#quien-soy">QUIEN SOY</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#servicios">SERVICIOS</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#contactanos">CONTACTANOS</a>
          </li>
        </ul>
      <button id="loginBtn" class="btn btn-outline-light" onclick="window.location.href='login.php'">Login</button>
      </div>
    </div>
  </nav>

  <!-- Contenido principal -->
  <main class="container my-5">
    <section id="inicio" class="mb-5">
      <h1 class="mb-3">Bienvenido a Mi Página</h1>
      <p>Esta es la sección de inicio.</p>
    </section>

    <section id="quien-soy" class="mb-5">
      <h2 class="mb-3">Quién Soy</h2>
      <p>Descripción sobre mí.</p>
    </section>

    <section id="servicios" class="mb-5">
      <h2 class="mb-3">Servicios</h2>
      <p>Descripción de servicios ofrecidos.</p>
    </section>

    <section id="contactanos" class="mb-5">
      <h2 class="mb-3">Contáctanos</h2>
      <p>Información de contacto.</p>
      <div class="d-flex gap-3">
        <a href="https://facebook.com" target="_blank" class="btn btn-primary" aria-label="Facebook">
          <i class="bi bi-facebook"></i> Facebook
        </a>
        <a href="https://twitter.com" target="_blank" class="btn btn-info text-white" aria-label="Twitter">
          <i class="bi bi-twitter"></i> Twitter
        </a>
        <a href="https://instagram.com" target="_blank" class="btn btn-danger" aria-label="Instagram">
          <i class="bi bi-instagram"></i> Instagram
        </a>
      </div>
    </section>
  </main>

  <!-- Bootstrap JS Bundle (Popper + Bootstrap JS) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <script src="script.js"></script>
</body>
</html>
