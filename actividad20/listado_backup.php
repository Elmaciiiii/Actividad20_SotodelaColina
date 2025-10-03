<?php include("conexion.php"); ?>

<?php
// Paginación
$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$registrosPorPagina = 5;
$comienzo = ($pagina - 1) * $registrosPorPagina;

// Filtros
$filtros = [];
if (!empty($_GET['zona'])) $filtros[] = "zona = '" . mysqli_real_escape_string($conexion, $_GET['zona']) . "'";
if (!empty($_GET['dormitorios'])) $filtros[] = "dormitorios = " . (int)$_GET['dormitorios'];

// Handle extras filter
if (!empty($_GET['extras'])) {
    $extras = is_array($_GET['extras']) ? $_GET['extras'] : [$_GET['extras']];
    $extrasConditions = [];
    foreach ($extras as $extra) {
        $extrasConditions[] = "FIND_IN_SET('" . mysqli_real_escape_string($conexion, $extra) . "', extras) > 0";
    }
    if (!empty($extrasConditions)) {
        $filtros[] = '(' . implode(' OR ', $extrasConditions) . ')';
    }
}

$where = count($filtros) ? "WHERE " . implode(" AND ", $filtros) : "";

// Total registros
$totalRegistros = mysqli_num_rows(mysqli_query($conexion, "SELECT * FROM viviendas $where"));
$totalPaginas = ceil($totalRegistros / $registrosPorPagina);

// Consulta principal
$registros = mysqli_query($conexion, "SELECT * FROM viviendas $where LIMIT $comienzo, $registrosPorPagina")
    or die("Error: " . mysqli_error($conexion));
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Listado de Viviendas - Inmobiliaria</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    .navbar {
      margin-bottom: 2rem;
      box-shadow: 0 2px 4px rgba(0,0,0,.1);
    }
    .property-actions .btn {
      margin-right: 5px;
      margin-bottom: 5px;
    }
    .no-results {
      padding: 3rem;
      text-align: center;
      background: #f8f9fa;
      border-radius: 10px;
      margin: 2rem 0;
    }
    .no-results i {
      font-size: 3rem;
      color: #6c757d;
      margin-bottom: 1rem;
    }
  </style>
</head>
<body class="bg-light">
  <!-- Barra de navegación -->
  <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #4e73df;">
    <div class="container">
      <a class="navbar-brand fw-bold me-auto" href="index.php">
        <i class="bi bi-house-door-fill me-2"></i>Inmobiliaria
      </a>
      <div class="d-flex">
        <a href="index.php" class="btn btn-outline-light me-2">
          <i class="bi bi-house me-1"></i> Inicio
        </a>
        <a href="agregar.php" class="btn btn-light">
          <i class="bi bi-plus-circle me-1"></i> Nueva Propiedad
        </a>
      </div>
    </div>
  </nav>

  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="mb-0"><i class="bi bi-house-check me-2"></i>Propiedades Disponibles</h1>
      <a href="#filtros" class="btn btn-outline-primary" data-bs-toggle="collapse" aria-expanded="false" aria-controls="filtros">
        <i class="bi bi-funnel"></i> Filtros
      </a>
    </div>

  <!-- Filtros -->
  <div id="filtros" class="collapse show">
    <div class="card mb-4">
      <div class="card-header bg-white">
        <h5 class="mb-0"><i class="bi bi-funnel me-2"></i>Filtros de Búsqueda</h5>
      </div>
      <div class="card-body">
        <form id="filtrosForm" class="row g-3" onsubmit="return false;">
          <div class="col-md-3">
            <label class="form-label">Zona</label>
            <select name="zona" class="form-select">
              <option value="">Todas las zonas</option>
              <option value="Norte" <?= (isset($_GET['zona']) && $_GET['zona'] == 'Norte') ? 'selected' : '' ?>>Norte</option>
              <option value="Sur" <?= (isset($_GET['zona']) && $_GET['zona'] == 'Sur') ? 'selected' : '' ?>>Sur</option>
              <option value="Este" <?= (isset($_GET['zona']) && $_GET['zona'] == 'Este') ? 'selected' : '' ?>>Este</option>
              <option value="Oeste" <?= (isset($_GET['zona']) && $_GET['zona'] == 'Oeste') ? 'selected' : '' ?>>Oeste</option>
              <option value="Centro" <?= (isset($_GET['zona']) && $_GET['zona'] == 'Centro') ? 'selected' : '' ?>>Centro</option>
            </select>
          </div>
          <div class="col-md-2">
            <label class="form-label">Dormitorios</label>
            <select name="dormitorios" class="form-select">
              <option value="">Cualquiera</option>
              <option value="1" <?= (isset($_GET['dormitorios']) && $_GET['dormitorios'] == '1') ? 'selected' : '' ?>>1 Dormitorio</option>
              <option value="2" <?= (isset($_GET['dormitorios']) && $_GET['dormitorios'] == '2') ? 'selected' : '' ?>>2 Dormitorios</option>
              <option value="3" <?= (isset($_GET['dormitorios']) && $_GET['dormitorios'] == '3') ? 'selected' : '' ?>>3 Dormitorios</option>
              <option value="4" <?= (isset($_GET['dormitorios']) && $_GET['dormitorios'] == '4') ? 'selected' : '' ?>>4 Dormitorios</option>
              <option value="5" <?= (isset($_GET['dormitorios']) && $_GET['dormitorios'] == '5') ? 'selected' : '' ?>>5+ Dormitorios</option>
            </select>
          </div>
          <div class="col-md-7">
            <label class="form-label">Extras</label>
            <div class="row row-cols-2 row-cols-md-3 g-2">
              <div class="col">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="extras[]" value="Piscina" id="piscina" <?= (isset($_GET['extras']) && in_array('Piscina', (array)$_GET['extras'])) ? 'checked' : '' ?>>
                  <label class="form-check-label" for="piscina">Piscina</label>
                </div>
              </div>
              <div class="col">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="extras[]" value="Jardín" id="jardin" <?= (isset($_GET['extras']) && in_array('Jardín', (array)$_GET['extras'])) ? 'checked' : '' ?>>
                  <label class="form-check-label" for="jardin">Jardín</label>
                </div>
              </div>
              <div class="col">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="extras[]" value="Garage" id="garage" <?= (isset($_GET['extras']) && in_array('Garage', (array)$_GET['extras'])) ? 'checked' : '' ?>>
                  <label class="form-check-label" for="garage">Garage</label>
                </div>
              </div>
              <div class="col">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="extras[]" value="Parrilla" id="parrilla" <?= (isset($_GET['extras']) && in_array('Parrilla', (array)$_GET['extras'])) ? 'checked' : '' ?>>
                  <label class="form-check-label" for="parrilla">Parrilla</label>
                </div>
              </div>
              <div class="col">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="extras[]" value="Seguridad" id="seguridad" <?= (isset($_GET['extras']) && in_array('Seguridad', (array)$_GET['extras'])) ? 'checked' : '' ?>>
                  <label class="form-check-label" for="seguridad">Seguridad 24hs</label>
                </div>
              </div>
              <div class="col">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="extras[]" value="SUM" id="sum" <?= (isset($_GET['extras']) && in_array('SUM', (array)$_GET['extras'])) ? 'checked' : '' ?>>
                  <label class="form-check-label" for="sum">SUM</label>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-3 d-flex align-items-end">
            <button type="submit" class="btn btn-primary me-2">
              <i class="bi bi-funnel me-1"></i> Aplicar Filtros
            </button>
            <a href="listado.php" class="btn btn-outline-secondary">
              <i class="bi bi-arrow-counterclockwise me-1"></i> Limpiar
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>

  <?php if ($totalRegistros == 0): ?>
    <div class="no-results text-center py-5">
      <i class="bi bi-house-x" style="font-size: 3rem; color: #6c757d;"></i>
      <h3 class="mt-3">No se encontraron propiedades</h3>
      <p class="text-muted mb-4">No hay viviendas que coincidan con los criterios de búsqueda.</p>
      <a href="agregar.php" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle-fill me-1 text-white" style="font-size: 0.875rem;"></i>Nueva Propiedad
      </a>
    </div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead class="table-light">
          <tr>
            <th>ID</th>
            <th>Tipo</th>
            <th>Zona</th>
            <th>Dirección</th>
            <th>Dormitorios</th>
            <th class="text-end">Precio</th>
            <th class="text-center">Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          while ($propiedad = mysqli_fetch_assoc($registros)) { 
            $extras = !empty($propiedad['extras']) ? explode(",", $propiedad['extras']) : [];
          ?>
            <tr>
              <td class="fw-bold">#<?= $propiedad['id'] ?></td>
              <td><?= htmlspecialchars($propiedad['tipo']) ?></td>
              <td><?= htmlspecialchars($propiedad['zona']) ?></td>
              <td><?= htmlspecialchars($propiedad['direccion']) ?></td>
              <td class="text-center">
                <div style="display: inline-flex; align-items: center; justify-content: center; width: 100%;">
                  <i class="bi bi-door-closed me-1"></i>
                  <span><?= $propiedad['dormitorios'] ?></span>
                </div>
              </td>
              <td class="text-end fw-bold text-primary">$<?= number_format($propiedad['precio'], 2, ',', '.') ?></td>
              <td class="text-center">
                <div class="btn-group" role="group">
                  <a href="editar.php?id=<?= $propiedad['id'] ?>" class="btn btn-sm btn-outline-primary" title="Editar">
                    <i class="bi bi-pencil"></i> Editar
                  </a>
                  <a href="eliminar.php?id=<?= $propiedad['id'] ?>" class="btn btn-sm btn-outline-danger" title="Eliminar" 
                     onclick="return confirm('¿Está seguro de que desea eliminar esta propiedad?')">
                    <i class="bi bi-trash"></i> Eliminar
                  </a>
                </div>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>

    <!-- Paginación -->
    <?php 
    // Función para mantener los parámetros de filtro
    function getPaginationUrl($page) {
        $params = $_GET;
        $params['pagina'] = $page;
        return '?' . http_build_query($params);
    }
    
    if ($totalPaginas > 1): 
    ?>
    <nav aria-label="Navegación de propiedades" class="mt-4">
      <ul class="pagination justify-content-center">
        <!-- Primera página -->
        <li class="page-item <?= $pagina <= 1 ? 'disabled' : '' ?>">
          <a class="page-link" href="<?= getPaginationUrl(1) ?>" aria-label="Primera" title="Primera página">
            <i class="bi bi-chevron-double-left"></i>
          </a>
        </li>
        
        <!-- Página anterior -->
        <li class="page-item <?= $pagina <= 1 ? 'disabled' : '' ?>">
          <a class="page-link" href="<?= getPaginationUrl($pagina - 1) ?>" aria-label="Anterior" title="Página anterior">
            <i class="bi bi-chevron-left"></i>
          </a>
        </li>
        
        <?php
        // Mostrar números de página con máximo 5 enlaces (2 a cada lado del actual)
        $inicio = max(1, $pagina - 2);
        $fin = min($totalPaginas, $inicio + 4);
        $inicio = max(1, $fin - 4);
        
        // Mostrar puntos suspensivos si hay páginas antes
        if ($inicio > 1) {
            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
        
        // Mostrar números de página
        for ($i = $inicio; $i <= $fin; $i++): 
        ?>
          <li class="page-item <?= $i == $pagina ? 'active' : '' ?>">
            <a class="page-link" href="<?= getPaginationUrl($i) ?>"><?= $i ?></a>
          </li>
        <?php 
        endfor;
        
        // Mostrar puntos suspensivos si hay páginas después
        if ($fin < $totalPaginas) {
            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
        ?>
        
        <!-- Siguiente página -->
        <li class="page-item <?= $pagina >= $totalPaginas ? 'disabled' : '' ?>">
          <a class="page-link" href="<?= getPaginationUrl($pagina + 1) ?>" aria-label="Siguiente" title="Siguiente página">
            <i class="bi bi-chevron-right"></i>
          </a>
        </li>
        
        <!-- Última página -->
        <li class="page-item <?= $pagina >= $totalPaginas ? 'disabled' : '' ?>">
          <a class="page-link" href="<?= getPaginationUrl($totalPaginas) ?>" aria-label="Última" title="Última página">
            <i class="bi bi-chevron-double-right"></i>
          </a>
        </li>
      </ul>
      <p class="text-center text-muted mt-2">
        Mostrando página <?= $pagina ?> de <?= $totalPaginas ?> | 
        Total: <?= $totalRegistros ?> propiedad<?= $totalRegistros != 1 ? 'es' : '' ?>
      </p>
    </nav>
    <?php endif; ?>
  <?php endif; ?>
  
  <footer class="mt-5 py-3 text-center text-muted">
    <div class="container">
      <p class="mb-0">

      </p>
      <p class="mb-0 mt-2">
        &copy; <?= date('Y') ?> Inmobiliaria. Todos los derechos reservados.
      </p>
    </div>
  </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Mostrar mensajes de éxito/error
  document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    
    if (urlParams.has('added')) {
      Swal.fire({
        title: '¡Éxito!',
        text: 'La propiedad se ha agregado correctamente.',
        icon: 'success',
        confirmButtonText: 'Aceptar',
        timer: 3000,
        timerProgressBar: true
      });
      // Limpiar el parámetro de la URL sin recargar la página
      const cleanUrl = window.location.pathname;
      window.history.replaceState({}, document.title, cleanUrl);
    }
    
    if (urlParams.has('updated')) {
      Swal.fire({
        title: '¡Actualizado!',
        text: 'La propiedad se ha actualizado correctamente.',
        icon: 'success',
        confirmButtonText: 'Aceptar',
        timer: 3000,
        timerProgressBar: true
      });
      // Limpiar el parámetro de la URL sin recargar la página
      const cleanUrl = window.location.pathname;
      window.history.replaceState({}, document.title, cleanUrl);
    }
    
    if (urlParams.has('deleted')) {
      Swal.fire({
        title: '¡Eliminada!',
        text: 'La propiedad ha sido eliminada correctamente.',
        icon: 'success',
        confirmButtonText: 'Aceptar',
        timer: 3000,
        timerProgressBar: true
      });
      // Limpiar el parámetro de la URL sin recargar la página
      const cleanUrl = window.location.pathname;
      window.history.replaceState({}, document.title, cleanUrl);
    }
    
    if (urlParams.has('error')) {
      let errorMessage = 'Ocurrió un error. Por favor, intente nuevamente.';
      if (urlParams.get('error') === 'delete_failed') {
        errorMessage = 'No se pudo eliminar la propiedad. Por favor, intente nuevamente.';
      }
      
      Swal.fire({
        title: 'Error',
        text: errorMessage,
        icon: 'error',
        confirmButtonText: 'Aceptar'
      });
      
      // Limpiar el parámetro de la URL sin recargar la página
      const cleanUrl = window.location.pathname;
      window.history.replaceState({}, document.title, cleanUrl);
    }

    // Cargar datos iniciales
    cargarDatos();
    
    // Manejar cambios en los filtros
    document.querySelectorAll('#filtrosForm select, #filtrosForm input[type="checkbox"]').forEach(element => {
      element.addEventListener('change', function() {
        cargarDatos(1); // Volver a la primera página al cambiar filtros
      });
    });
    
    // Manejar clic en los enlaces de paginación
    document.addEventListener('click', function(e) {
      if (e.target.closest('.page-link') && e.target.getAttribute('data-page')) {
        e.preventDefault();
        const pagina = parseInt(e.target.getAttribute('data-page'));
        cargarDatos(pagina);
      }
    });
    
    // Función para cargar datos mediante AJAX
    function cargarDatos(pagina = 1) {
      const formData = new FormData(document.getElementById('filtrosForm'));
      formData.append('pagina', pagina);
      
      // Mostrar indicador de carga
      const resultadosContainer = document.getElementById('resultados-container');
      resultadosContainer.innerHTML = `
        <div class="text-center py-5">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Cargando...</span>
          </div>
          <p class="mt-2">Cargando propiedades...</p>
        </div>`;
      
      // Construir URL con parámetros
      const params = new URLSearchParams();
      formData.forEach((value, key) => {
        if (Array.isArray(value)) {
          value.forEach(val => params.append(key + '[]', val));
        } else {
          if (value !== '') params.append(key, value);
        }
      });
      
      // Actualizar la URL sin recargar la página
      const newUrl = window.location.pathname + '?' + params.toString();
      window.history.pushState({}, '', newUrl);
      
      // Realizar la petición AJAX
      fetch('ajax_listado.php?' + params.toString())
        .then(response => response.json())
        .then(data => {
          // Actualizar el contenido de la página
          resultadosContainer.innerHTML = data.html;
          
          // Actualizar el título de la página
          document.title = `Propiedades (Página ${data.pagina}) - Inmobiliaria`;
          
          // Desplazarse suavemente al principio de los resultados
          window.scrollTo({
            top: resultadosContainer.offsetTop - 20,
            behavior: 'smooth'
          });
        })
        .catch(error => {
          console.error('Error al cargar los datos:', error);
          resultadosContainer.innerHTML = `
            <div class="alert alert-danger" role="alert">
              <i class="bi bi-exclamation-triangle-fill me-2"></i>
              Ocurrió un error al cargar las propiedades. Por favor, intente nuevamente.
            </div>`;
        });
    }
  });
  
  // Activar tooltips de Bootstrap
  document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl);
    });
  });
      const params = new URLSearchParams(window.location.search);
      
      // Mantener todos los parámetros de búsqueda
      ['zona', 'dormitorios', 'extras'].forEach(param => {
        if (params.has(param) && !url.searchParams.has(param)) {
          url.searchParams.set(param, params.get(param));
        }
      });
      
      link.href = url.toString();
    });
  });
</script>
</body>
</html>
<?php mysqli_close($conexion); ?>
