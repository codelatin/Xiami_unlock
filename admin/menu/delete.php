<?php
require_once '../../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAuth();

// Obtener ID de la opción de menú
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$id) {
    $_SESSION['error_message'] = 'ID de opción no válido';
    header('Location: index.php');
    exit();
}

// Verificar si la opción existe
$stmt = $pdo->prepare("SELECT * FROM menu_options WHERE id = ?");
$stmt->execute([$id]);
$menu_option = $stmt->fetch();

if (!$menu_option) {
    $_SESSION['error_message'] = 'Opción de menú no encontrada';
    header('Location: index.php');
    exit();
}

// Verificar si tiene subopciones
$stmt = $pdo->prepare("SELECT COUNT(*) as suboptions_count FROM menu_options WHERE parent_id = ?");
$stmt->execute([$id]);
$suboptions = $stmt->fetch();

// Procesar eliminación si se confirma
if (isset($_GET['confirm']) && $_GET['confirm'] === 'yes') {
    try {
        $pdo->beginTransaction();
        
        // Primero eliminar subopciones si existen
        if ($suboptions['suboptions_count'] > 0) {
            $stmt = $pdo->prepare("DELETE FROM menu_options WHERE parent_id = ?");
            $stmt->execute([$id]);
        }
        
        // Luego eliminar la opción principal
        $stmt = $pdo->prepare("DELETE FROM menu_options WHERE id = ?");
        $stmt->execute([$id]);
        
        $pdo->commit();
        
        $_SESSION['success_message'] = 'Opción de menú eliminada correctamente';
        if ($suboptions['suboptions_count'] > 0) {
            $_SESSION['success_message'] .= ' junto con ' . $suboptions['suboptions_count'] . ' subopciones';
        }
        
    } catch (PDOException $e) {
        $pdo->rollBack();
        $_SESSION['error_message'] = 'Error al eliminar la opción: ' . $e->getMessage();
    }
    
    header('Location: index.php');
    exit();
}

// Si no se ha confirmado, mostrar página de confirmación
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Eliminar Opción de Menú - GD solutions Admin</title>
    
    <?php include '../includes/header.php'; ?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <?php include '../includes/sidebar.php'; ?>

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Eliminar Opción de Menú</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="index.php">Menú</a></li>
                            <li class="breadcrumb-item active">Eliminar</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6 mx-auto">
                        <div class="card card-danger">
                            <div class="card-header">
                                <h3 class="card-title">Confirmar Eliminación</h3>
                            </div>
                            
                            <div class="card-body">
                                <div class="alert alert-warning">
                                    <h5><i class="icon fas fa-exclamation-triangle"></i> ¡Advertencia!</h5>
                                    Estás a punto de eliminar una opción del menú. Esta acción no se puede deshacer.
                                </div>
                                
                                <div class="menu-item-info p-3 border rounded mb-3">
                                    <h4>Información de la opción a eliminar:</h4>
                                    <table class="table table-sm">
                                        <tr>
                                            <th width="120">Título:</th>
                                            <td><?php echo htmlspecialchars($menu_option['title']); ?></td>
                                        </tr>
                                        <tr>
                                            <th>URL:</th>
                                            <td><?php echo htmlspecialchars($menu_option['url']); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Icono:</th>
                                            <td>
                                                <?php if ($menu_option['icon']): ?>
                                                <i class="<?php echo htmlspecialchars($menu_option['icon']); ?>"></i>
                                                <?php echo htmlspecialchars($menu_option['icon']); ?>
                                                <?php else: ?>
                                                <span class="text-muted">Ninguno</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Estado:</th>
                                            <td>
                                                <span class="badge badge-<?php echo $menu_option['is_active'] ? 'success' : 'danger'; ?>">
                                                    <?php echo $menu_option['is_active'] ? 'Activo' : 'Inactivo'; ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Subopciones:</th>
                                            <td>
                                                <span class="badge badge-<?php echo $suboptions['suboptions_count'] > 0 ? 'warning' : 'success'; ?>">
                                                    <?php echo $suboptions['suboptions_count']; ?> subopciones
                                                </span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                                
                                <?php if ($suboptions['suboptions_count'] > 0): ?>
                                <div class="alert alert-danger">
                                    <h5><i class="icon fas fa-exclamation-circle"></i> ¡Atención!</h5>
                                    Esta opción tiene <?php echo $suboptions['suboptions_count']; ?> subopciones que también serán eliminadas.
                                </div>
                                <?php endif; ?>
                                
                                <div class="text-center">
                                    <p class="mb-3">¿Estás seguro de que deseas eliminar esta opción del menú?</p>
                                    
                                    <div class="btn-group">
                                        <a href="delete.php?id=<?php echo $id; ?>&confirm=yes" class="btn btn-danger">
                                            <i class="fas fa-trash mr-1"></i> Sí, eliminar
                                        </a>
                                        <a href="index.php" class="btn btn-success">
                                            <i class="fas fa-times mr-1"></i> Cancelar
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card-footer">
                                <div class="text-muted small">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Esta acción afectará la navegación del sitio web inmediatamente.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <?php include '../includes/footer.php'; ?>
</div>
</body>
</html>