<?php
include("conexion.php");

// Obtener parámetros de la solicitud
$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$registrosPorPagina = 5;
$comienzo = ($pagina - 1) * $registrosPorPagina;

// Construir consulta con filtros
$filtros = [];
if (!empty($_GET['zona'])) $filtros[] = "zona = '" . mysqli_real_escape_string($conexion, $_GET['zona']) . "'";
if (!empty($_GET['dormitorios'])) $filtros[] = "dormitorios = " . (int)$_GET['dormitorios'];

// Manejar filtro de extras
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

// Obtener total de registros
$totalRegistros = mysqli_num_rows(mysqli_query($conexion, "SELECT * FROM viviendas $where"));
$totalPaginas = ceil($totalRegistros / $registrosPorPagina);

// Obtener datos de la página actual
$query = "SELECT * FROM viviendas $where ORDER BY id DESC LIMIT $comienzo, $registrosPorPagina";
$result = mysqli_query($conexion, $query);

// Construir el HTML de la tabla
ob_start();
if ($totalRegistros == 0) {
    echo '<div class="no-results text-center py-5">
            <i class="bi bi-house-x" style="font-size: 3rem; color: #6c757d;"></i>
            <h3 class="mt-3">No se encontraron propiedades</h3>
            <p class="text-muted mb-4">No hay viviendas que coincidan con los criterios de búsqueda.</p>
            <a href="agregar.php" class="btn btn-primary btn-sm">
              <i class="bi bi-plus-circle-fill me-1 text-white" style="font-size: 0.875rem;"></i>Nueva Propiedad
            </a>
          </div>';
} else {
    echo '<div class="table-responsive">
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
              <tbody>';

    while ($propiedad = mysqli_fetch_assoc($result)) {
        echo '<tr>
                <td class="fw-bold">#' . $propiedad['id'] . '</td>
                <td>' . htmlspecialchars($propiedad['tipo']) . '</td>
                <td>' . htmlspecialchars($propiedad['zona']) . '</td>
                <td>' . htmlspecialchars($propiedad['direccion']) . '</td>
                <td class="text-center">
                  <div style="display: inline-flex; align-items: center; justify-content: center; width: 100%;">
                    <i class="bi bi-door-closed me-1"></i>
                    <span>' . $propiedad['dormitorios'] . '</span>
                  </div>
                </td>
                <td class="text-end fw-bold text-primary">$' . number_format($propiedad['precio'], 2, ',', '.') . '</td>
                <td class="text-center">
                  <div class="btn-group" role="group">
                    <a href="editar.php?id=' . $propiedad['id'] . '" class="btn btn-sm btn-outline-primary" title="Editar">
                      <i class="bi bi-pencil"></i> Editar
                    </a>
                    <a href="eliminar.php?id=' . $propiedad['id'] . '" class="btn btn-sm btn-outline-danger" title="Eliminar" 
                       onclick="return confirm(\'¿Está seguro de que desea eliminar esta propiedad?\')">
                      <i class="bi bi-trash"></i> Eliminar
                    </a>
                  </div>
                </td>
              </tr>';
    }

    echo '    </tbody>
          </table>
        </div>';

    // Generar paginación
    if ($totalPaginas > 1) {
        echo '<nav aria-label="Navegación de propiedades" class="mt-4">
                <ul class="pagination justify-content-center">';

        // Primera página
        echo '<li class="page-item ' . ($pagina <= 1 ? 'disabled' : '') . '">
                <a class="page-link" href="#" data-page="1">Primera</a>
              </li>
              <li class="page-item ' . ($pagina <= 1 ? 'disabled' : ''). '">
                <a class="page-link" href="#" data-page="' . ($pagina - 1) . '">Anterior</a>
              </li>';

        // Números de página
        $inicio = max(1, $pagina - 2);
        $fin = min($totalPaginas, $pagina + 2);

        if ($inicio > 1) {
            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }

        for ($i = $inicio; $i <= $fin; $i++) {
            $active = $i == $pagina ? 'active' : '';
            echo '<li class="page-item ' . $active . '"><a class="page-link" href="#" data-page="' . $i . '">' . $i . '</a></li>';
        }

        if ($fin < $totalPaginas) {
            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }

        // Última página
        echo '  <li class="page-item ' . ($pagina >= $totalPaginas ? 'disabled' : '') . '">
                  <a class="page-link" href="#" data-page="' . ($pagina + 1) . '">Siguiente</a>
                </li>
                <li class="page-item ' . ($pagina >= $totalPaginas ? 'disabled' : '') . '">
                  <a class="page-link" href="#" data-page="' . $totalPaginas . '">Última</a>
                </li>';

        echo '  </ul>
            </nav>';
    }
}

$html = ob_get_clean();

// Devolver respuesta en formato JSON
header('Content-Type: application/json');
echo json_encode([
    'html' => $html,
    'total' => $totalRegistros,
    'pagina' => $pagina,
    'totalPaginas' => $totalPaginas
]);
?>
