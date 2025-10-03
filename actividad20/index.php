<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inmobiliaria - Inicio</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
  <style>
    .hero-section {
      background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
      color: white;
      padding: 4rem 0;
      margin-bottom: 2rem;
      border-radius: 0 0 10px 10px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    .stat-card {
      background: white;
      border-radius: 10px;
      padding: 1.5rem;
      margin-bottom: 1.5rem;
      box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
      transition: transform 0.3s;
    }
    .stat-card:hover {
      transform: translateY(-5px);
    }
    .stat-icon {
      font-size: 2.5rem;
      margin-bottom: 1rem;
      color: #4e73df;
    }
    .property-card {
      transition: transform 0.3s;
      margin-bottom: 1.5rem;
    }
    .property-card:hover {
      transform: translateY(-5px);
    }
    .footer {
      background-color: #f8f9fc;
      padding: 2rem 0;
      margin-top: 3rem;
      border-top: 1px solid #e3e6f0;
    }
  </style>
</head>
<body class="bg-light">
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #4e73df;">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">
        <i class="bi bi-house-door-fill me-2"></i>Inmobiliaria
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link active" href="index.php">Inicio</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="listado.php">Ver Propiedades</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="agregar.php">Agregar Propiedad</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <header class="hero-section text-center">
    <div class="container">
      <h1 class="display-4 fw-bold mb-4">Encuentra tu hogar ideal</h1>
      <p class="lead mb-4">Explora nuestra selección de propiedades exclusivas</p>
      <a href="listado.php" class="btn btn-light btn-lg me-2">
        <i class="bi bi-search me-2"></i>Explorar Propiedades
      </a>
      <a href="agregar.php" class="btn btn-outline-light btn-lg">
        <i class="bi bi-plus-circle me-2"></i>Publicar Propiedad
      </a>
    </div>
  </header>

  <!-- Stats Section -->
  <section class="container py-5">
    <div class="row text-center">
      <?php
      // Obtener estadísticas
      $total_propiedades = mysqli_fetch_array(mysqli_query($conexion, "SELECT COUNT(*) as total FROM viviendas"))['total'];
      $promedio_precio = mysqli_fetch_array(mysqli_query($conexion, "SELECT AVG(precio) as promedio FROM viviendas"))['promedio'];
      $tipos_propiedades = mysqli_query($conexion, "SELECT COUNT(DISTINCT tipo) as tipos FROM viviendas");
      $total_tipos = mysqli_fetch_array($tipos_propiedades)['tipos'];
      ?>
      
      <div class="col-md-4">
        <div class="stat-card text-center">
          <div class="stat-icon">
            <i class="bi bi-house"></i>
          </div>
          <h3 class="h4"><?= $total_propiedades ?></h3>
          <p class="text-muted">Propiedades Disponibles</p>
        </div>
      </div>
      
      <div class="col-md-4">
        <div class="stat-card text-center">
          <div class="stat-icon">
            <i class="bi bi-tags"></i>
          </div>
          <h3 class="h4">$<?= number_format($promedio_precio, 2, ',', '.') ?></h3>
          <p class="text-muted">Precio Promedio</p>
        </div>
      </div>
      
      <div class="col-md-4">
        <div class="stat-card text-center">
          <div class="stat-icon">
            <i class="bi bi-grid-3x3"></i>
          </div>
          <h3 class="h4"><?= $total_tipos ?></h3>
          <p class="text-muted">Tipos de Propiedades</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Últimas Propiedades -->
  <section class="container py-5">
    <h2 class="text-center mb-5">Últimas Propiedades Agregadas</h2>
    <div class="row">
      <?php
      $ultimas_propiedades = mysqli_query($conexion, "SELECT * FROM viviendas ORDER BY id DESC LIMIT 3");
      if(mysqli_num_rows($ultimas_propiedades) > 0) {
        while($propiedad = mysqli_fetch_array($ultimas_propiedades)) {
          $extras = !empty($propiedad['extras']) ? explode(',', $propiedad['extras']) : [];
      ?>
      <div class="col-md-4">
        <div class="card property-card h-100">
          <div class="position-relative">
            <div style="height: 200px; background: #f8f9fa; display: flex; align-items: center; justify-content: center;">
              <i class="bi bi-house" style="font-size: 4rem; color: #ddd;"></i>
            </div>
            <div class="position-absolute top-0 end-0 m-2">
              <span class="badge bg-primary"><?= $propiedad['tipo'] ?></span>
            </div>
          </div>
          <div class="card-body">
            <h5 class="card-title"><?= $propiedad['tipo'] ?> en <?= $propiedad['zona'] ?></h5>
            <p class="card-text">
              <i class="bi bi-geo-alt"></i> <?= $propiedad['direccion'] ?><br>
              <i class="bi bi-arrows-angle-contract"></i> <?= $propiedad['tamano'] ?> m² | 
              <i class="bi bi-door-closed"></i> <?= $propiedad['dormitorios'] ?> Dorm.
            </p>
            <?php if(!empty($extras)): ?>
              <div class="mb-2">
                <?php foreach($extras as $extra): ?>
                  <span class="badge bg-info text-dark me-1"><?= $extra ?></span>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
            <div class="d-flex justify-content-between align-items-center">
              <h4 class="text-primary mb-0">$<?= number_format($propiedad['precio'], 0, ',', '.') ?></h4>
              <a href="editar.php?id=<?= $propiedad['id'] ?>" class="btn btn-sm btn-outline-primary">Ver Detalles</a>
            </div>
          </div>
        </div>
      </div>
      <?php 
        } 
      } else {
        echo '<div class="col-12 text-center"><p class="text-muted">No hay propiedades disponibles en este momento.</p></div>';
      }
      ?>
    </div>
    <div class="text-center mt-4">
      <a href="listado.php" class="btn btn-primary">Ver Todas las Propiedades</a>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="container text-center">
      <h4 class="mb-3">Sistema de Gestión Inmobiliaria</h4>
      <p class="text-muted mb-0">© <?= date('Y') ?> Inmobiliaria. Todos los derechos reservados.</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php mysqli_close($conexion); ?>
