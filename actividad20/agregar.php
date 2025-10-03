<?php 
include("conexion.php");

// Definir opciones predefinidas
$tipos_vivienda = [
    'Casa' => 'Casa',
    'Departamento' => 'Departamento',
    'PH' => 'PH',
    'Cochera' => 'Cochera',
    'Local' => 'Local',
    'Oficina' => 'Oficina'
];

$zonas = [
    'Norte' => 'Norte',
    'Sur' => 'Sur',
    'Este' => 'Este',
    'Oeste' => 'Oeste',
    'Centro' => 'Centro'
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
    'Seguridad' => 'Seguridad 24hs',
    'SUM' => 'SUM (Salón de usos múltiples)'
];

// Procesar el formulario
$mensaje_error = '';
$valores_por_defecto = [
    'tipo' => '',
    'zona' => '',
    'direccion' => '',
    'dormitorios' => '',
    'precio' => '',
    'tamano' => '',
    'extras' => []
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validar y sanitizar entradas
    $tipo = trim($_POST['tipo'] ?? '');
    $zona = trim($_POST['zona'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');
    $dormitorios = (int)($_POST['dormitorios'] ?? 0);
    $precio = (float)($_POST['precio'] ?? 0);
    $tamano = (int)($_POST['tamano'] ?? 0);
    $extras = $_POST['extras'] ?? [];
    
    // Validaciones
    if (empty($tipo) || !array_key_exists($tipo, $tipos_vivienda)) {
        $mensaje_error .= "Seleccione un tipo de vivienda válido.\n";
    }
    
    if (empty($zona) || !array_key_exists($zona, $zonas)) {
        $mensaje_error .= "Seleccione una zona válida.\n";
    }
    
    if (empty($direccion) || strlen($direccion) < 5) {
        $mensaje_error .= "La dirección debe tener al menos 5 caracteres.\n";
    }
    
    if ($dormitorios < 0 || $dormitorios > 10) {
        $mensaje_error .= "El número de dormitorios debe estar entre 0 y 10.\n";
    }
    
    if ($precio <= 0 || $precio > 10000000) {
        $mensaje_error .= "El precio debe ser mayor a 0 y menor a $10,000,000.\n";
    }
    
    if ($tamano <= 0 || $tamano > 10000) {
        $mensaje_error .= "El tamaño debe ser mayor a 0 y menor a 10,000 m².\n";
    }
    
    // Si no hay errores, insertar en la base de datos
    if (empty($mensaje_error)) {
        $extras_str = implode(",", $extras);
        $sql = "INSERT INTO viviendas (tipo, zona, direccion, dormitorios, precio, tamano, extras) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, "sssidis", $tipo, $zona, $direccion, $dormitorios, $precio, $tamano, $extras_str);
        
        if (mysqli_stmt_execute($stmt)) {
            $nuevo_id = mysqli_insert_id($conexion);
            header('Location: listado.php?added=1');
            exit();
        } else {
            $mensaje_error = "Error al guardar la vivienda: " . mysqli_error($conexion);
        }
    }
    
    // Guardar valores ingresados para mostrarlos de nuevo en caso de error
    $valores_por_defecto = [
        'tipo' => $tipo,
        'zona' => $zona,
        'direccion' => $direccion,
        'dormitorios' => $dormitorios,
        'precio' => $precio,
        'tamano' => $tamano,
        'extras' => $extras
    ];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Agregar Vivienda - Inmobiliaria</title>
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
    </div>
  </nav>

  <div class="container py-5">
    <div class="form-container">
      <h2 class="text-center mb-4"><i class="bi bi-house-add me-2"></i>Nueva Propiedad</h2>
      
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
                <option value="" disabled selected>Seleccione un tipo</option>
                <?php foreach ($tipos_vivienda as $valor => $texto): ?>
                  <option value="<?= htmlspecialchars($valor) ?>" <?= ($valor === $valores_por_defecto['tipo']) ? 'selected' : '' ?>><?= htmlspecialchars($texto) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            
            <div class="col-md-6 mb-3">
              <label for="zona" class="form-label required">Zona</label>
              <select class="form-select" id="zona" name="zona" required>
                <option value="" disabled selected>Seleccione una zona</option>
                <?php foreach ($zonas as $valor => $texto): ?>
                  <option value="<?= htmlspecialchars($valor) ?>" <?= ($valor === $valores_por_defecto['zona']) ? 'selected' : '' ?>><?= htmlspecialchars($texto) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            
            <div class="col-12 mb-3">
              <label for="direccion" class="form-label required">Dirección Completa</label>
              <input type="text" class="form-control" id="direccion" name="direccion" 
                     value="<?= htmlspecialchars($valores_por_defecto['direccion']) ?>" required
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
                <option value="" disabled selected>Seleccione</option>
                <?php foreach ($dormitorios_opciones as $valor => $texto): ?>
                  <option value="<?= $valor ?>" <?= ($valor == $valores_por_defecto['dormitorios']) ? 'selected' : '' ?>><?= $texto ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            
            <div class="col-md-4 mb-3">
              <label for="precio" class="form-label required">Precio ($)</label>
              <div class="input-group">
                <span class="input-group-text">$</span>
                <input type="number" class="form-control" id="precio" name="precio" 
                       value="<?= $valores_por_defecto['precio'] > 0 ? $valores_por_defecto['precio'] : '' ?>" 
                       min="0" step="0.01" required>
              </div>
              <small class="text-muted">Ej: 125000.50</small>
            </div>
            
            <div class="col-md-4 mb-3">
              <label for="tamano" class="form-label required">Tamaño (m²)</label>
              <div class="input-group">
                <input type="number" class="form-control" id="tamano" name="tamano" 
                       value="<?= $valores_por_defecto['tamano'] > 0 ? $valores_por_defecto['tamano'] : '' ?>" 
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
            <?php foreach ($extras_opciones as $valor => $texto): ?>
            <div class="col-md-4 mb-2">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="extras[]" 
                       value="<?= htmlspecialchars($valor) ?>" id="extra_<?= $valor ?>"
                       <?= in_array($valor, $valores_por_defecto['extras']) ? 'checked' : '' ?>>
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
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-save me-1"></i> Guardar Propiedad
          </button>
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
    
    // Mostrar mensaje de éxito si se redirigió desde una actualización
    <?php if (isset($_GET['success']) && $_GET['success'] == '1'): ?>
    document.addEventListener('DOMContentLoaded', function() {
      Swal.fire({
        title: '¡Éxito!',
        text: 'La propiedad se ha actualizado correctamente',
        icon: 'success',
        confirmButtonText: 'Aceptar'
      }).then(() => {
        // Eliminar el parámetro de la URL sin recargar la página
        window.history.replaceState({}, document.title, window.location.pathname);
      });
    });
    <?php endif; ?>
  </script>
</body>
</html>
