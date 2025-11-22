<?php
session_start();

// Ejemplo simple de restricción de acceso
if (!isset($_SESSION["usuario"])) {
  header("Location: login.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Panel de Inicio</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Iconos Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
    body {
      background-color: #f8f9fa;
    }

    /* Sidebar */
    #sidebar {
      height: 100vh;
      width: 250px;
      background-color: #343a40;
      color: #fff;
      position: fixed;
      top: 0;
      left: 0;
      transition: all 0.3s;
    }

    #sidebar .nav-link {
      color: #ccc;
      padding: 12px 20px;
      display: block;
    }

    #sidebar .nav-link:hover,
    #sidebar .nav-link.active {
      background-color: #495057;
      color: #fff;
    }

    #sidebar .nav-link i {
      margin-right: 10px;
    }

    /* Contenido principal */
    #content {
      margin-left: 250px;
      padding: 30px;
      transition: all 0.3s;
    }

    /* Toggle (para pantallas pequeñas) */
    #toggleSidebar {
      display: none;
    }

    @media (max-width: 768px) {
      #sidebar {
        left: -250px;
      }

      #sidebar.active {
        left: 0;
      }

      #toggleSidebar {
        display: inline-block;
      }

      #content {
        margin-left: 0;
      }
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div id="sidebar">
    <h4 class="text-center py-3 border-bottom border-secondary">Menú</h4>
    <nav class="nav flex-column">
      <a class="nav-link active" href="#"><i class="bi bi-house"></i> Inicio</a>
      <a class="nav-link" href="#"><i class="bi bi-gear"></i> Configuración</a>
      <a class="nav-link" href="#"><i class="bi bi-people"></i> Clientes</a>
      <a class="nav-link" href="#"><i class="bi bi-truck"></i> Proveedores</a>
      <a class="nav-link" href="#"><i class="bi bi-bag"></i> Compras</a>
      <a class="nav-link" href="#"><i class="bi bi-cart"></i> Ventas</a>
      <a class="nav-link" href="#"><i class="bi bi-person"></i> Usuarios</a>
      <a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right"></i> Cerrar Sesión</a>
    </nav>
  </div>

  <!-- Contenido principal -->
  <div id="content">
    <button class="btn btn-outline-secondary mb-3" id="toggleSidebar">
      <i class="bi bi-list"></i>
    </button>
    <h1>Bienvenido, <?= htmlspecialchars($_SESSION["usuario"]) ?> 👋</h1>
    <p>Este es tu panel principal. Aquí podrás acceder a las diferentes secciones desde el menú lateral.</p>

    <div class="card mt-4">
      <div class="card-body">
        <h5 class="card-title">Resumen</h5>
        <p class="card-text">Aquí podrías mostrar estadísticas, gráficos o datos importantes.</p>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Mostrar / ocultar sidebar en móviles
    const toggleBtn = document.getElementById("toggleSidebar");
    const sidebar = document.getElementById("sidebar");

    toggleBtn.addEventListener("click", () => {
      sidebar.classList.toggle("active");
    });
  </script>
</body>
</html>
