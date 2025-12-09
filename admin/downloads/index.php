<?php
require_once '../../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAuth();

/* Función para formatear el tamaño del archivo
function formatFileSize($bytes) {
    if ($bytes == 0) return "0 B";
    $s = array('B', 'KB', 'MB', 'GB', 'TB', 'PB');
    $e = floor(log($bytes, 1024));
    return round($bytes/pow(1024, $e), 2)." ".$s[$e];
}*/

// Procesar eliminación de archivo
if (isset($_GET['delete'])) {
    $file_id = intval($_GET['delete']);
    
    // Primero obtener información del archivo para eliminarlo físicamente
    $stmt = $pdo->prepare("SELECT file_url FROM downloads WHERE id = ?");
    $stmt->execute([$file_id]);
    $file = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($file) {
        // Eliminar el archivo físico si existe
        if (file_exists($file['file_url'])) {
            unlink($file['file_url']);
        }
        
        // Eliminar el registro de la base de datos
        $stmt = $pdo->prepare("DELETE FROM downloads WHERE id = ?");
        $stmt->execute([$file_id]);
        
        $_SESSION['success_message'] = 'Archivo eliminado correctamente';
    } else {
        $_SESSION['error_message'] = 'El archivo no existe';
    }
    
    header('Location: index.php');
    exit();
}

// Procesar cambio de visibilidad
if (isset($_GET['toggle_visibility'])) {
    $file_id = intval($_GET['toggle_visibility']);
    
    $stmt = $pdo->prepare("UPDATE downloads SET is_public = NOT is_public WHERE id = ?");
    $stmt->execute([$file_id]);
    
    $_SESSION['success_message'] = 'Visibilidad actualizada correctamente';
    header('Location: index.php');
    exit();
}

// Obtener todos los archivos
$query = "SELECT * FROM downloads ORDER BY upload_date DESC";
$stmt = $pdo->prepare($query);
$stmt->execute();
$files = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Contadores para estadísticas
$total_files = count($files);
$public_files = 0;
$total_download_count = 0;

foreach ($files as $file) {
    if ($file['is_public']) {
        $public_files++;
    }
    $total_download_count += $file['download_count'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestión de Archivos - GD solutions Admin</title>
    
    <?php include '../includes/header.php'; ?>
    
    <style>
    .file-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        margin-right: 15px;
    }
    
    .file-stats {
        background: linear-gradient(45deg, #007bff, #0056b3);
        color: white;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
    }
    
    .file-card {
        transition: transform 0.2s;
        border: 1px solid #e3e6f0;
        border-radius: 10px;
        overflow: hidden;
    }
    
    .file-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    
    .file-preview {
        max-width: 100px;
        max-height: 100px;
        object-fit: contain;
    }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <?php include '../includes/sidebar.php'; ?>

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Gestión de Archivos</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Archivos</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <?php if (isset($_SESSION['success_message'])): ?>
                <div class="alert alert-success alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <h5><i class="icon fas fa-check"></i> Éxito!</h5>
                    <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
                </div>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['error_message'])): ?>
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <h5><i class="icon fas fa-ban"></i> Error!</h5>
                    <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
                </div>
                <?php endif; ?>
                
                <!-- Estadísticas -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="file-stats text-center">
                            <h3><i class="fas fa-file"></i> <?php echo $total_files; ?></h3>
                            <p>Total de Archivos</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="file-stats text-center" style="background: linear-gradient(45deg, #28a745, #1e7e34);">
                            <h3><i class="fas fa-eye"></i> <?php echo $public_files; ?></h3>
                            <p>Públicos</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="file-stats text-center" style="background: linear-gradient(45deg, #6c757d, #495057);">
                            <h3><i class="fas fa-download"></i> <?php echo $total_download_count; ?></h3>
                            <p>Descargas Totales</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="file-stats text-center" style="background: linear-gradient(45deg, #17a2b8, #138496);">
                            <h3><i class="fas fa-plus-circle"></i></h3>
                            <p><a href="add.php" style="color: white; text-decoration: underline;">Nuevo Archivo</a></p>
                        </div>
                    </div>
                </div>

                <!-- Lista de Archivos -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Todos los Archivos</h3>
                        <div class="card-tools">
                            <div class="input-group input-group-sm">
                                <input type="text" id="searchFiles" class="form-control" placeholder="Buscar...">
                                <div class="input-group-append">
                                    <button class="btn btn-primary">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <?php if (empty($files)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-file fa-3x text-muted mb-3"></i>
                            <h4 class="text-muted">No hay archivos disponibles</h4>
                            <p class="text-muted">Comienza agregando tu primer archivo</p>
                            <a href="add_file.php" class="btn btn-primary">
                                <i class="fas fa-plus mr-2"></i> Agregar Archivo
                            </a>
                        </div>
                        <?php else: ?>
                        <div class="table-responsive">
                            <table id="filesTable" class="table table-hover">
                                <thead>
                                    <tr>
                                        <th style="width: 50px;">Icono</th>
                                        <th>Nombre</th>
                                        <th>Categoría</th>
                                        <th>Tamaño</th>
                                        <th>Descargas</th>
                                        <th>Estado</th>
                                        <th>Fecha</th>
                                        <th style="width: 120px;">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($files as $file): 
                                        $file_ext = pathinfo($file['file_url'], PATHINFO_EXTENSION);
                                        $icon_class = '';
                                        $icon_bg = '';
                                        
                                        switch(strtolower($file_ext)) {
                                            case 'exe':
                                            case 'msi':
                                                $icon_class = 'fas fa-windows';
                                                $icon_bg = 'bg-primary';
                                                break;
                                            case 'dmg':
                                            case 'pkg':
                                                $icon_class = 'fas fa-apple';
                                                $icon_bg = 'bg-secondary';
                                                break;
                                            case 'zip':
                                            case 'rar':
                                            case '7z':
                                                $icon_class = 'fas fa-file-archive';
                                                $icon_bg = 'bg-warning';
                                                break;
                                            case 'pdf':
                                                $icon_class = 'fas fa-file-pdf';
                                                $icon_bg = 'bg-danger';
                                                break;
                                            case 'txt':
                                            case 'doc':
                                            case 'docx':
                                                $icon_class = 'fas fa-file-alt';
                                                $icon_bg = 'bg-info';
                                                break;
                                            case 'jpg':
                                            case 'jpeg':
                                            case 'png':
                                            case 'gif':
                                                $icon_class = 'fas fa-image';
                                                $icon_bg = 'bg-success';
                                                break;
                                            default:
                                                $icon_class = 'fas fa-file';
                                                $icon_bg = 'bg-dark';
                                        }
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="file-icon <?php echo $icon_bg; ?>">
                                                <i class="<?php echo $icon_class; ?> text-white"></i>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="font-weight-bold"><a href="http://localhost/GD Solutions/uploads/files/<?php echo htmlspecialchars($file['file_name']); ?>"><?php echo htmlspecialchars($file['title']); ?></a> </div>
                                            <div class="text-muted small"><?php echo htmlspecialchars($file['description']); ?></div>
                                        </td>
                                        <td>
                                            <span class="badge badge-info"><?php echo htmlspecialchars($file['category']); ?></span>
                                        </td>
                                        <td>
                                            <span class="badge badge-secondary"><?php echo formatFileSize($file['file_size']);?></span>
                                        </td>
                                        <td>
                                            <span class="badge badge-success"><?php echo $file['download_count']; ?></span>
                                        </td>
                                        <td>
                                            <span class="badge badge-<?php echo $file['is_public'] ? 'success' : 'secondary'; ?>">
                                                <?php echo $file['is_public'] ? 'Público' : 'Oculto'; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="small text-muted">
                                                <?php echo date('d/m/Y', strtotime($file['upload_date'])); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="edit_file.php?id=<?php echo $file['id']; ?>" class="btn btn-sm btn-info" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="?toggle_visibility=<?php echo $file['id']; ?>" class="btn btn-sm btn-<?php echo $file['is_public'] ? 'warning' : 'success'; ?>" title="<?php echo $file['is_public'] ? 'Ocultar' : 'Publicar'; ?>">
                                                <i class="fas fa-eye<?php echo $file['is_public'] ? '' : '-slash'; ?>"></i>
                                            </a>
                                            <button onclick="confirmDelete(<?php echo $file['id']; ?>)" class="btn btn-sm btn-danger" title="Eliminar">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script>
    $(function () {
        $('#filesTable').DataTable({
            "responsive": true,
            "autoWidth": false,
            "order": [[6, 'desc']],
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Spanish.json"
            }
        });
        
        // Búsqueda en tiempo real
        $('#searchFiles').on('keyup', function() {
            $('#filesTable').DataTable().search(this.value).draw();
        });
    });
    
    function confirmDelete(fileId) {
        if (confirm('¿Estás seguro de que deseas eliminar este archivo? Esta acción no se puede deshacer.')) {
            window.location.href = '?delete=' + fileId;
        }
    }
    </script>
</div>
</body>
</html>