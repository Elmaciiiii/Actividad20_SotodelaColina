<?php 
include("conexion.php");

// Definir opciones predefinidas (igual que en agregar.php)
$tipos_vivienda = [
    'Casa' => 'Casa',
    'Departamento' => 'Departamento',
    'PH' => 'PH',
    'Cochera' => 'Cochera',
    'Local' => 'Local',
    'Oficina' => 'Oficina'
];

$zonas = [
    'Centro' => 'Centro',
    'Norte' => 'Zona Norte',
    'Sur' => 'Zona Sur',
    'Este' => 'Zona Este',
    'Oeste' => 'Zona Oeste',
    'Noroeste' => 'Noroeste',
    'Noreste' => 'Noreste',
    'Sudoeste' => 'Sudoeste',
    'Sudeste' => 'Sudeste'
];

$dormitorios_opciones = [
    '1' => '1 Dormitorio',
    '2' => '2 Dormitorios',
    '3' => '3 Dormitorios',
    '4' => '4 Dormitorios',
    '5' => '5 o más Dormitorios'
];

$extras_opciones = [
    'Piscina' => 'Piscina',
    'Jardín' => 'Jardín',
    'Garage' => 'Garage',
    'Parrilla' => 'Parrilla',
    'Seguridad 24hs' => 'Seguridad 24hs',
    'SUM' => 'SUM (Salón de usos múltiples)'
];

// Obtener ID de la vivienda a editar
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Obtener datos actuales de la vivienda
$consulta = mysqli_prepare($conexion, "SELECT * FROM viviendas WHERE id = ?");
mysqli_stmt_bind_param($consulta, "i", $id);
mysqli_stmt_execute($consulta);
$resultado = mysqli_stmt_get_result($consulta);
$vivienda = mysqli_fetch_assoc($resultado);

// Si no se encuentra la vivienda, redirigir
if (!$vivienda) {
    header("Location: listado.php?error=vivienda_no_encontrada");
    exit();
}

// Procesar el formulario de actualización
$mensaje_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validar y sanitizar entradas
    $tipo = trim($_POST['tipo'] ?? '');
    $zona = trim($_POST['zona'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');
    $dormitorios = (int)($_POST['dormitorios'] ?? 0);
    $precio = (float)($_POST['precio'] ?? 0);
    $tamano = (int)($_POST['tamano'] ?? 0);
    // Asegurarse de que $extras sea un array y limpiar cada valor
    $extras = [];
    if (isset($_POST['extras']) && is_array($_POST['extras'])) {
        $extras = array_map('trim', $_POST['extras']);
        // Filtrar valores vacíos
        $extras = array_filter($extras, function($value) {
            return $value !== '';
        });
    }
    
    // Validaciones
    if (empty($tipo) || !array_key_exists($tipo, $tipos_vivienda)) {
        $mensaje_error .= "Seleccione un tipo de vivienda válido.\n";
    }
    
    // Si no hay errores, actualizar en la base de datos
    if (empty($mensaje_error)) {
        // Asegurarse de que los extras sean una cadena separada por comas sin espacios
        $extras_str = !empty($extras) ? implode(",", array_unique($extras)) : '';
        $sql = "UPDATE viviendas SET 
                tipo = ?, 
                zona = ?, 
                direccion = ?, 
                dormitorios = ?, 
                precio = ?, 
                tamano = ?, 
                extras = ? 
                WHERE id = ?";
        
        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, "sssdidsi", $tipo, $zona, $direccion, $dormitorios, $precio, $tamano, $extras_str, $id);
        
        if (mysqli_stmt_execute($stmt)) {
            // Redirigir directamente a listado.php con parámetro de éxito
            header('Location: listado.php?updated=1');
            exit();
        } else {
            $mensaje_error = "Error al actualizar la propiedad: " . mysqli_error($conexion);
        }
    }
}

// Obtener extras actuales de la vivienda y limpiar espacios
$extras_actuales = [];
if (!empty($vivienda['extras'])) {
    $extras_actuales = array_map('trim', explode(",", $vivienda['extras']));
    // Filtrar valores vacíos
    $extras_actuales = array_filter($extras_actuales, function($value) {
        return $value !== '';
    });
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Propiedad - Inmobiliaria</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    .form-container {
      max-width: 800px;
      margin: 2rem auto;
      background: white;
      padding: 2rem;
      border-radius: 10px;
      box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
    }
    .form-section {
      margin-bottom: 2rem;
    }
    .form-section h4 {
      color: #4e73df;
      padding-bottom: 0.5rem;
      border-bottom: 2px solid #4e73df;
      margin-bottom: 1.5rem;
    }
    .required:after {
      content: " *";
      color: red;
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
      <a href="listado.php" class="btn btn-outline-light ms-auto me-2">
        <i class="bi bi-arrow-left me-1"></i> Volver al Listado
      </a>
    </div>
  </nav>

  <div class="container py-5">
    <div class="form-container">
      <h2 class="text-center mb-4"><i class="bi bi-pencil-square me-2"></i>Editar Propiedad #<?= htmlspecialchars($vivienda['id']) ?></h2>
      
      <?php if (!empty($mensaje_error)): ?>
      <div class="alert alert-danger" role="alert">
        <h5 class="alert-heading"><i class="bi bi-exclamation-triangle-fill"></i> Error en el formulario</h5>
        <p><?= nl2br(htmlspecialchars($mensaje_error)) ?></p>
      </div>
      <?php endif; ?>
      
      <form method="POST" id="formVivienda" onsubmit="return validarFormulario()">
        <!-- Sección 1: Información Básica -->
        <div class="form-section">
          <h4><i class="bi bi-info-circle"></i> Información Básica</h4>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="tipo" class="form-label required">Tipo de Propiedad</label>
              <select class="form-select" id="tipo" name="tipo" required>
                <option value="" disabled>Seleccione un tipo</option>
                <?php foreach ($tipos_vivienda as $valor => $texto): ?>
                  <option value="<?= htmlspecialchars($valor) ?>" <?= ($valor === $vivienda['tipo']) ? 'selected' : '' ?>><?= htmlspecialchars($texto) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            
            <div class="col-md-6 mb-3">
              <label for="zona" class="form-label required">Zona</label>
              <select class="form-select" id="zona" name="zona" required>
                <option value="" disabled>Seleccione una zona</option>
                <?php foreach ($zonas as $valor => $texto): ?>
                  <option value="<?= htmlspecialchars($valor) ?>" <?= ($valor === $vivienda['zona']) ? 'selected' : '' ?>><?= htmlspecialchars($texto) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            
            <div class="col-12 mb-3">
              <label for="direccion" class="form-label required">Dirección Completa</label>
              <input type="text" class="form-control" id="direccion" name="direccion" 
                     value="<?= htmlspecialchars($vivienda['direccion']) ?>" required
                     placeholder="Ej: Av. San Martín 1234">
            </div>
          </div>
        </div>
        
        <!-- Sección 2: Características -->
        <div class="form-section">
          <h4><i class="bi bi-list-check"></i> Características</h4>
          <div class="row">
            <div class="col-md-4 mb-3">
              <label for="dormitorios" class="form-label required">Dormitorios</label>
              <select class="form-select" id="dormitorios" name="dormitorios" required>
                <option value="" disabled>Seleccione</option>
                <?php foreach ($dormitorios_opciones as $valor => $texto): ?>
                  <option value="<?= $valor ?>" <?= ($valor == $vivienda['dormitorios']) ? 'selected' : '' ?>><?= $texto ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            
            <div class="col-md-4 mb-3">
              <label for="precio" class="form-label required">Precio ($)</label>
              <div class="input-group">
                <span class="input-group-text">$</span>
                <input type="number" class="form-control" id="precio" name="precio" 
                       value="<?= htmlspecialchars($vivienda['precio']) ?>" 
                       min="0" step="0.01" required>
              </div>
              <small class="text-muted">Ej: 125000.50</small>
            </div>
            
            <div class="col-md-4 mb-3">
              <label for="tamano" class="form-label required">Tamaño (m²)</label>
              <div class="input-group">
                <input type="number" class="form-control" id="tamano" name="tamano" 
                       value="<?= htmlspecialchars($vivienda['tamano']) ?>" 
                       min="1" max="10000" required>
                <span class="input-group-text">m²</span>
              </div>
              <small class="text-muted">Máximo 10,000 m²</small>
            </div>
          </div>
        </div>
        
        <!-- Sección 3: Extras -->
        <div class="form-section">
          <h4><i class="bi bi-star"></i> Extras (Opcional)</h4>
          <div class="row">
            <?php 
            // Asegurarse de que $extras_actuales es un array y limpiar espacios en blanco
            $extras_actuales = !empty($vivienda['extras']) ? array_map('trim', explode(',', $vivienda['extras'])) : [];
            
            foreach ($extras_opciones as $valor => $texto): 
                $checked = in_array($valor, $extras_actuales) ? 'checked' : '';
            ?>
            <div class="col-md-4 mb-2">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="extras[]" 
                       value="<?= htmlspecialchars($valor) ?>" id="extra_<?= $valor ?>"
                       <?= $checked ?>>
                <label class="form-check-label" for="extra_<?= $valor ?>">
                  <?= htmlspecialchars($texto) ?>
                </label>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        
        <!-- Botones -->
        <div class="d-flex justify-content-between mt-4">
          <a href="listado.php" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Volver al Listado
          </a>
          <div>
            <a href="eliminar.php?id=<?= $vivienda['id'] ?>" class="btn btn-danger me-2" onclick="return confirm('¿Está seguro de que desea eliminar esta propiedad? Esta acción no se puede deshacer.');">
              <i class="bi bi-trash me-1"></i> Eliminar
            </a>
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-save me-1"></i> Guardar Cambios
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- Footer -->
  <footer class="footer mt-5 py-3 bg-light">
    <div class="container text-center">
      <span class="text-muted">© <?= date('Y') ?> Inmobiliaria. Todos los derechos reservados.</span>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Validación del formulario del lado del cliente
    function validarFormulario() {
      const precio = document.getElementById('precio').value;
      const tamano = document.getElementById('tamano').value;
      
      if (parseFloat(precio) <= 0 || parseFloat(precio) > 10000000) {
        Swal.fire({
          title: 'Error',
          text: 'El precio debe ser mayor a 0 y menor a $10,000,000',
          icon: 'error',
          confirmButtonText: 'Entendido'
        });
        return false;
      }
      
      if (parseInt(tamano) <= 0 || parseInt(tamano) > 10000) {
        Swal.fire({
          title: 'Error',
          text: 'El tamaño debe ser mayor a 0 y menor a 10,000 m²',
          icon: 'error',
          confirmButtonText: 'Entendido'
        });
        return false;
      }
      
      return true;
    }
  </script>
</body>
</html>
<?php mysqli_close($conexion); ?>
