<?php
require_once '../../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAuth();

// Eliminar opción de menú
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    $stmt = $pdo->prepare("SELECT * FROM menu_options WHERE id = ?");
    $stmt->execute([$id]);
    
    if ($stmt->fetch()) {
        $pdo->prepare("DELETE FROM menu_options WHERE id = ? OR parent_id = ?")->execute([$id, $id]);
        $_SESSION['success_message'] = 'Opción de menú eliminada correctamente';
    } else {
        $_SESSION['error_message'] = 'Opción no encontrada';
    }
    
    header('Location: index.php');
    exit();
}

// Cambiar estado
if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    
    $stmt = $pdo->prepare("SELECT is_active FROM menu_options WHERE id = ?");
    $stmt->execute([$id]);
    $option = $stmt->fetch();
    
    if ($option) {
        $new_status = $option['is_active'] ? 0 : 1;
        $pdo->prepare("UPDATE menu_options SET is_active = ? WHERE id = ?")->execute([$new_status, $id]);
        $_SESSION['success_message'] = 'Estado actualizado';
    }
    
    header('Location: index.php');
    exit();
}

// Obtener todas las opciones del menú
$query = "SELECT m.*, 
          (SELECT COUNT(*) FROM menu_options WHERE parent_id = m.id) as suboptions_count
          FROM menu_options m 
          ORDER BY parent_id IS NULL DESC, display_order, title";
          
$options = $pdo->query($query)->fetchAll(PDO::FETCH_ASSOC);

// Separar opciones principales y subopciones
$main_options = array_filter($options, function($opt) {
    return $opt['parent_id'] === null;
});

$sub_options = array_filter($options, function($opt) {
    return $opt['parent_id'] !== null;
});

// Agrupar subopciones por parent_id
$suboptions_by_parent = [];
foreach ($sub_options as $sub) {
    $suboptions_by_parent[$sub['parent_id']][] = $sub;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestión de Menú - GD solutions Admin</title>
    
    <?php include '../includes/header.php'; ?>
    <style>
    .menu-item {
        border-left: 3px solid #e5e7eb;
        padding-left: 1rem;
    }
    .submenu-item {
        border-left: 3px solid #ff6700;
        margin-left: 2rem;
        padding-left: 1rem;
        background-color: #f9fafb;
    }
    .drag-handle {
        cursor: move;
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
                        <h1>Gestión de Menú de Navegación</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Menú</li>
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
                
                <div class="row">
                    <div class="col-md-5">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">Agregar Opción de Menú</h3>
                            </div>
                            
                            <form action="add.php" method="post">
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="title">Título *</label>
                                        <input type="text" class="form-control" id="title" name="title" placeholder="Ej: Servicios" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="url">URL *</label>
                                        <input type="text" class="form-control" id="url" name="url" placeholder="Ej: #services o servicios.php" required>
                                        <small class="form-text text-muted">Para enlaces externos usar: https://...</small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="icon">Icono (FontAwesome)</label>
                                        <input type="text" class="form-control" id="icon" name="icon" placeholder="Ej: fas fa-cogs">
                                        <small class="form-text text-muted">Usar clases de FontAwesome. Ej: fas fa-home</small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="parent_id">Opción Principal</label>
                                        <select class="form-control" id="parent_id" name="parent_id">
                                            <option value="">-- Opción Principal --</option>
                                            <?php foreach ($main_options as $option): ?>
                                            <option value="<?php echo $option['id']; ?>"><?php echo htmlspecialchars($option['title']); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <small class="form-text text-muted">Seleccionar solo si es una subopción</small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="display_order">Orden de Visualización</label>
                                        <input type="number" class="form-control" id="display_order" name="display_order" value="0" min="0">
                                    </div>
                                    
                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox">
                                            <input class="custom-control-input" type="checkbox" id="is_external" name="is_external" value="1">
                                            <label for="is_external" class="custom-control-label">Enlace externo</label>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox">
                                            <input class="custom-control-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
                                            <label for="is_active" class="custom-control-label">Activo</label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">Guardar Opción</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <div class="col-md-7">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Opciones del Menú</h3>
                            </div>
                            <div class="card-body">
                                <div id="menuOptionsList">
                                    <?php if (empty($options)): ?>
                                        <div class="text-center text-muted py-4">
                                            <i class="fas fa-list-alt fa-3x mb-3"></i>
                                            <p>No hay opciones de menú configuradas</p>
                                        </div>
                                    <?php else: ?>
                                        <?php foreach ($main_options as $option): ?>
                                        <div class="menu-item card mb-2">
                                            <div class="card-body py-2">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div class="d-flex align-items-center">
                                                        <span class="drag-handle text-muted mr-2">
                                                            <i class="fas fa-bars"></i>
                                                        </span>
                                                        <?php if ($option['icon']): ?>
                                                        <i class="<?php echo $option['icon']; ?> text-primary mr-2"></i>
                                                        <?php endif; ?>
                                                        <div>
                                                            <div class="font-weight-bold"><?php echo htmlspecialchars($option['title']); ?></div>
                                                            <small class="text-muted"><?php echo htmlspecialchars($option['url']); ?></small>
                                                        </div>
                                                    </div>
                                                    <div class="btn-group">
                                                        <span class="badge badge-<?php echo $option['is_active'] ? 'success' : 'danger'; ?> mr-2">
                                                            <?php echo $option['is_active'] ? 'Activo' : 'Inactivo'; ?>
                                                        </span>
                                                        <a href="edit.php?id=<?php echo $option['id']; ?>" class="btn btn-sm btn-warning">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <a href="index.php?toggle=<?php echo $option['id']; ?>" class="btn btn-sm btn-<?php echo $option['is_active'] ? 'secondary' : 'success'; ?>">
                                                            <i class="fas fa-<?php echo $option['is_active'] ? 'eye-slash' : 'eye'; ?>"></i>
                                                        </a>
                                                        <a href="index.php?delete=<?php echo $option['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar esta opción y todas sus subopciones?')">
                                                            <i class="fas fa-trash"></i>
                                                        </a>
                                                    </div>

                                                </div>
                                            </div>
                                            
                                            <!-- Subopciones -->
                                            <?php if (isset($suboptions_by_parent[$option['id']])): ?>
                                            <div class="suboptions-list">
                                                <?php foreach ($suboptions_by_parent[$option['id']] as $suboption): ?>
                                                <div class="submenu-item card mb-1 mx-3">
                                                    <div class="card-body py-2">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <div class="d-flex align-items-center">
                                                                <span class="drag-handle text-muted mr-2">
                                                                    <i class="fas fa-bars"></i>
                                                                </span>
                                                                <?php if ($suboption['icon']): ?>
                                                                <i class="<?php echo $suboption['icon']; ?> text-orange mr-2"></i>
                                                                <?php endif; ?>
                                                                <div>
                                                                    <div class="font-weight-bold"><?php echo htmlspecialchars($suboption['title']); ?></div>
                                                                    <small class="text-muted"><?php echo htmlspecialchars($suboption['url']); ?></small>
                                                                </div>
                                                            </div>
                                                            <div class="btn-group">
                                                                <span class="badge badge-<?php echo $suboption['is_active'] ? 'success' : 'danger'; ?> mr-2">
                                                                    <?php echo $suboption['is_active'] ? 'Activo' : 'Inactivo'; ?>
                                                                </span>
                                                                <a href="edit.php?id=<?php echo $suboption['id']; ?>" class="btn btn-sm btn-warning">
                                                                    <i class="fas fa-edit"></i>
                                                                </a>
                                                                <a href="index.php?toggle=<?php echo $suboption['id']; ?>" class="btn btn-sm btn-<?php echo $suboption['is_active'] ? 'secondary' : 'success'; ?>">
                                                                    <i class="fas fa-<?php echo $suboption['is_active'] ? 'eye-slash' : 'eye'; ?>"></i>
                                                                </a>
                                                                <a href="index.php?delete=<?php echo $suboption['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar esta subopción?')">
                                                                    <i class="fas fa-trash"></i>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php endforeach; ?>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script>
    $(function () {
        // Hacer la lista ordenable
        $('#menuOptionsList').sortable({
            handle: '.drag-handle',
            update: function(event, ui) {
                // Aquí puedes agregar la lógica para guardar el nuevo orden
                console.log('Orden cambiado');
            }
        });
    });
    </script>
</div>
</body>
</html>