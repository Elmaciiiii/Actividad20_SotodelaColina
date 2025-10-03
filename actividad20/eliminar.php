<?php 
ob_start(); // Start output buffering
include("conexion.php");

// Verificar si se proporcionó un ID válido
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Verificar si se confirmó la eliminación
$confirmado = isset($_GET['confirmar']) && $_GET['confirmar'] === 'si';

if ($id > 0) {
    if ($confirmado) {
        // Usar consulta preparada para prevenir inyección SQL
        $stmt = mysqli_prepare($conexion, "DELETE FROM viviendas WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        
        if (mysqli_stmt_execute($stmt)) {
            // Éxito al eliminar - Redirigir directamente
            header('Location: listado.php?deleted=1');
            exit();
        } else {
            // Error al eliminar - Redirigir con mensaje de error
            header('Location: listado.php?error=delete_failed');
            exit();
        }
        
        mysqli_stmt_close($stmt);
        exit();
    } else {
        // Mostrar confirmación antes de eliminar
        echo "<!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Confirmar Eliminación - Inmobiliaria</title>
            <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css' rel='stylesheet'>
            <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css'>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <style>
                .confirmation-container {
                    max-width: 600px;
                    margin: 100px auto;
                    padding: 2rem;
                    background: white;
                    border-radius: 10px;
                    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
                    text-align: center;
                }
                .btn-cancel {
                    margin-right: 10px;
                }
            </style>
        </head>
        <body class='bg-light'>
            <div class='container'>
                <div class='confirmation-container'>
                    <div class='mb-4'>
                        <i class='bi bi-exclamation-triangle-fill text-warning' style='font-size: 4rem;'></i>
                        <h2 class='mt-3'>¿Está seguro?</h2>
                        <p class='text-muted'>Esta acción no se puede deshacer. La propiedad será eliminada permanentemente.</p>
                    </div>
                    <div class='d-flex justify-content-center'>
                        <a href='listado.php' class='btn btn-outline-secondary btn-cancel'>
                            <i class='bi bi-x-circle me-1'></i> Cancelar
                        </a>
                        <a href='eliminar.php?id=$id&confirmar=si' class='btn btn-danger'>
                            <i class='bi bi-trash me-1'></i> Sí, eliminar
                        </a>
                    </div>
                </div>
            </div>
            <script src='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js'></script>
        </body>
        </html>";
        exit();
    }
} else {
    // ID no válido
    echo "<script>
        Swal.fire({
            title: 'Error',
            text: 'ID de propiedad no válido',
            icon: 'error',
            confirmButtonText: 'Okay'
        }).then((result) => {
            window.location.href = 'listado.php';
        });
    </script>";
    exit();
}

// Cerrar conexión
mysqli_close($conexion);
?>
