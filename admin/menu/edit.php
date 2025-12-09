<?php
require_once '../../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAuth();

// Obtener ID de la opción de menú
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Obtener información de la opción
$stmt = $pdo->prepare("SELECT * FROM menu_options WHERE id = ?");
$stmt->execute([$id]);
$menu_option = $stmt->fetch();

if (!$menu_option) {
    $_SESSION['error_message'] = 'Opción de menú no encontrada';
    header('Location: index.php');
    exit();
}

// Obtener opciones principales para el dropdown
$main_options = $pdo->query("SELECT * FROM menu_options WHERE parent_id IS NULL AND id != $id ORDER BY display_order, title")->fetchAll();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $url = trim($_POST['url']);
    $icon = trim($_POST['icon']);
    $parent_id = !empty($_POST['parent_id']) ? intval($_POST['parent_id']) : null;
    $display_order = intval($_POST['display_order']);
    $is_external = isset($_POST['is_external']) ? 1 : 0;
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    // Validaciones
    if (empty($title)) {
        $errors[] = 'El título es requerido';
    }
    
    if (empty($url)) {
        $errors[] = 'La URL es requerida';
    }
    
    // Validar que no sea su propio padre
    if ($parent_id == $id) {
        $errors[] = 'Una opción no puede ser padre de sí misma';
    }
    
    // Validar jerarquía (evitar loops)
    if ($parent_id) {
        $stmt = $pdo->prepare("SELECT parent_id FROM menu_options WHERE id = ?");
        $stmt->execute([$parent_id]);
        $parent_parent = $stmt->fetch();
        
        if ($parent_parent && $parent_parent['parent_id'] == $id) {
            $errors[] = 'No se puede crear una jerarquía circular';
        }
    }
    
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("UPDATE menu_options SET title = ?, url = ?, icon = ?, parent_id = ?, display_order = ?, is_external = ?, is_active = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$title, $url, $icon, $parent_id, $display_order, $is_external, $is_active, $id]);
            
            $_SESSION['success_message'] = 'Opción de menú actualizada correctamente';
            header('Location: index.php');
            exit();
        } catch (PDOException $e) {
            $errors[] = 'Error al actualizar la opción: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar Opción de Menú - GD solutions Admin</title>
    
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
                        <h1>Editar Opción de Menú</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="index.php">Menú</a></li>
                            <li class="breadcrumb-item active">Editar</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6 mx-auto">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">Editar Opción de Menú</h3>
                            </div>
                            
                            <form action="" method="post">
                                <div class="card-body">
                                    <?php if (!empty($errors)): ?>
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            <?php foreach ($errors as $error): ?>
                                            <li><?php echo $error; ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <div class="form-group">
                                        <label for="title">Título *</label>
                                        <input type="text" class="form-control" id="title" name="title" 
                                               placeholder="Ej: Servicios" 
                                               value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : htmlspecialchars($menu_option['title']); ?>" 
                                               required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="url">URL *</label>
                                        <input type="text" class="form-control" id="url" name="url" 
                                               placeholder="Ej: #services o servicios.php" 
                                               value="<?php echo isset($_POST['url']) ? htmlspecialchars($_POST['url']) : htmlspecialchars($menu_option['url']); ?>" 
                                               required>
                                        <small class="form-text text-muted">
                                            Para enlaces externos usar: https://... y marcar la casilla "Enlace externo"
                                        </small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="icon">Icono (FontAwesome)</label>
                                        <input type="text" class="form-control" id="icon" name="icon" 
                                               placeholder="Ej: fas fa-cogs" 
                                               value="<?php echo isset($_POST['icon']) ? htmlspecialchars($_POST['icon']) : htmlspecialchars($menu_option['icon']); ?>">
                                        <small class="form-text text-muted">
                                            Usar clases de FontAwesome. Ej: fas fa-home, fas fa-cogs, etc.
                                        </small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="parent_id">Opción Principal</label>
                                        <select class="form-control" id="parent_id" name="parent_id">
                                            <option value="">-- Opción Principal (ninguna) --</option>
                                            <?php foreach ($main_options as $option): ?>
                                            <option value="<?php echo $option['id']; ?>" 
                                                <?php echo (isset($_POST['parent_id']) && $_POST['parent_id'] == $option['id']) || 
                                                         (!isset($_POST['parent_id']) && $menu_option['parent_id'] == $option['id']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($option['title']); ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <small class="form-text text-muted">
                                            Seleccionar solo si esta es una subopción de otra opción principal
                                        </small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="display_order">Orden de Visualización</label>
                                        <input type="number" class="form-control" id="display_order" name="display_order" 
                                               value="<?php echo isset($_POST['display_order']) ? htmlspecialchars($_POST['display_order']) : $menu_option['display_order']; ?>" 
                                               min="0">
                                    </div>
                                    
                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox">
                                            <input class="custom-control-input" type="checkbox" id="is_external" name="is_external" value="1" 
                                                <?php echo (isset($_POST['is_external']) && $_POST['is_external']) || 
                                                         (!isset($_POST['is_external']) && $menu_option['is_external']) ? 'checked' : ''; ?>>
                                            <label for="is_external" class="custom-control-label">Enlace externo</label>
                                        </div>
                                        <small class="form-text text-muted">
                                            Marcar si la URL es un enlace externo al sitio web
                                        </small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox">
                                            <input class="custom-control-input" type="checkbox" id="is_active" name="is_active" value="1" 
                                                <?php echo (isset($_POST['is_active']) && $_POST['is_active']) || 
                                                         (!isset($_POST['is_active']) && $menu_option['is_active']) ? 'checked' : ''; ?>>
                                            <label for="is_active" class="custom-control-label">Activo</label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">Actualizar Opción</button>
                                    <a href="index.php" class="btn btn-default">Cancelar</a>
                                    
                                    <?php if ($menu_option['parent_id'] === null): ?>
                                    <span class="badge badge-info ml-2">
                                        <i class="fas fa-sitemap mr-1"></i> Opción Principal
                                    </span>
                                    <?php else: ?>
                                    <span class="badge badge-secondary ml-2">
                                        <i class="fas fa-level-down-alt mr-1"></i> Subopción
                                    </span>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>
                        
                        <!-- Información adicional -->
                        <div class="card card-info">
                            <div class="card-header">
                                <h3 class="card-title">Información Adicional</h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>ID:</strong><br>
                                        <?php echo $menu_option['id']; ?>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Creado:</strong><br>
                                        <?php echo date('d/m/Y H:i', strtotime($menu_option['created_at'])); ?>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <strong>Actualizado:</strong><br>
                                        <?php echo date('d/m/Y H:i', strtotime($menu_option['updated_at'])); ?>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Estado actual:</strong><br>
                                        <span class="badge badge-<?php echo $menu_option['is_active'] ? 'success' : 'danger'; ?>">
                                            <?php echo $menu_option['is_active'] ? 'Activo' : 'Inactivo'; ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <?php if ($menu_option['parent_id'] !== null): ?>
                                <div class="row mt-2">
                                    <div class="col-md-12">
                                        <strong>Opción padre:</strong><br>
                                        <?php 
                                        $stmt = $pdo->prepare("SELECT title FROM menu_options WHERE id = ?");
                                        $stmt->execute([$menu_option['parent_id']]);
                                        $parent = $stmt->fetch();
                                        echo $parent ? htmlspecialchars($parent['title']) : 'No encontrada';
                                        ?>
                                    </div>
                                </div>
                                <?php endif; ?>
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
        // Validación de URL para enlaces externos
        $('#is_external').on('change', function() {
            const urlField = $('#url');
            if (this.checked && !urlField.val().startsWith('http')) {
                urlField.val('https://');
            }
        });
        
        // Validar URL al enviar el formulario
        $('form').on('submit', function() {
            const isExternal = $('#is_external').is(':checked');
            const url = $('#url').val();
            
            if (isExternal && !url.startsWith('http')) {
                alert('Los enlaces externos deben comenzar con http:// o https://');
                return false;
            }
            
            return true;
        });
    });
    </script>
</div>
</body>
</html>