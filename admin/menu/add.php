<?php
require_once '../../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAuth();

// Obtener opciones principales para el dropdown
$main_options = $pdo->query("SELECT * FROM menu_options WHERE parent_id IS NULL ORDER BY display_order, title")->fetchAll();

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
    
    // Validar URL para enlaces externos
    if ($is_external && !preg_match('/^https?:\/\//', $url)) {
        $errors[] = 'Los enlaces externos deben comenzar con http:// o https://';
    }
    
    // Validar que no sea su propio padre (si se seleccionó un padre)
    if ($parent_id) {
        // Esta validación se hace principalmente al editar, pero por si acaso
        $stmt = $pdo->prepare("SELECT id FROM menu_options WHERE id = ?");
        $stmt->execute([$parent_id]);
        if (!$stmt->fetch()) {
            $errors[] = 'La opción principal seleccionada no existe';
        }
    }
    
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO menu_options (title, url, icon, parent_id, display_order, is_external, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $url, $icon, $parent_id, $display_order, $is_external, $is_active]);
            
            $_SESSION['success_message'] = 'Opción de menú agregada correctamente';
            header('Location: index.php');
            exit();
        } catch (PDOException $e) {
            $errors[] = 'Error al agregar la opción: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Agregar Opción de Menú - GD solutions Admin</title>
    
    <?php include '../includes/header.php'; ?>
    <style>
    .icon-preview {
        width: 20px;
        height: 20px;
        display: inline-block;
        text-align: center;
        margin-right: 5px;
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
                        <h1>Agregar Opción de Menú</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="index.php">Menú</a></li>
                            <li class="breadcrumb-item active">Agregar</li>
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
                                <h3 class="card-title">Nueva Opción de Menú</h3>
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
                                               placeholder="Ej: Servicios, Productos, Contacto" 
                                               value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>" 
                                               required>
                                        <small class="form-text text-muted">Nombre que aparecerá en el menú</small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="url">URL *</label>
                                        <input type="text" class="form-control" id="url" name="url" 
                                               placeholder="Ej: #services, servicios.php, https://..." 
                                               value="<?php echo isset($_POST['url']) ? htmlspecialchars($_POST['url']) : ''; ?>" 
                                               required>
                                        <small class="form-text text-muted">
                                            Para secciones de la misma página usar: #section-name<br>
                                            Para páginas internas usar: pagina.php<br>
                                            Para enlaces externos usar: https://...
                                        </small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="icon">Icono (FontAwesome)</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" id="icon" name="icon" 
                                                   placeholder="Ej: fas fa-cogs, fas fa-home" 
                                                   value="<?php echo isset($_POST['icon']) ? htmlspecialchars($_POST['icon']) : ''; ?>">
                                            <div class="input-group-append">
                                                <span class="input-group-text">
                                                    <span id="icon-preview">
                                                        <?php if (isset($_POST['icon']) && !empty($_POST['icon'])): ?>
                                                        <i class="<?php echo htmlspecialchars($_POST['icon']); ?>"></i>
                                                        <?php else: ?>
                                                        <i class="fas fa-question"></i>
                                                        <?php endif; ?>
                                                    </span>
                                                </span>
                                            </div>
                                        </div>
                                        <small class="form-text text-muted">
                                            Clases de FontAwesome. Ej: 
                                            <span class="badge badge-light">fas fa-home</span>
                                            <span class="badge badge-light">fas fa-cogs</span>
                                            <span class="badge badge-light">fas fa-envelope</span>
                                        </small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="parent_id">Opción Principal</label>
                                        <select class="form-control" id="parent_id" name="parent_id">
                                            <option value="">-- Opción Principal (ninguna) --</option>
                                            <?php foreach ($main_options as $option): ?>
                                            <option value="<?php echo $option['id']; ?>" 
                                                <?php echo (isset($_POST['parent_id']) && $_POST['parent_id'] == $option['id']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($option['title']); ?>
                                                <?php if ($option['icon']): ?>
                                                <i class="<?php echo htmlspecialchars($option['icon']); ?> ml-1"></i>
                                                <?php endif; ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <small class="form-text text-muted">
                                            Seleccionar solo si esta es una subopción de otra opción principal.<br>
                                            Dejar vacío para crear una opción principal.
                                        </small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="display_order">Orden de Visualización</label>
                                        <input type="number" class="form-control" id="display_order" name="display_order" 
                                               value="<?php echo isset($_POST['display_order']) ? htmlspecialchars($_POST['display_order']) : '0'; ?>" 
                                               min="0">
                                        <small class="form-text text-muted">
                                            Número que determina el orden de aparición en el menú (menor = primero)
                                        </small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox">
                                            <input class="custom-control-input" type="checkbox" id="is_external" name="is_external" value="1" 
                                                <?php echo (isset($_POST['is_external']) && $_POST['is_external']) ? 'checked' : ''; ?>>
                                            <label for="is_external" class="custom-control-label">Enlace externo</label>
                                        </div>
                                        <small class="form-text text-muted">
                                            Marcar si la URL es un enlace externo al sitio web (comienza con http:// o https://)
                                        </small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox">
                                            <input class="custom-control-input" type="checkbox" id="is_active" name="is_active" value="1" 
                                                <?php echo !isset($_POST['is_active']) || $_POST['is_active'] ? 'checked' : ''; ?>>
                                            <label for="is_active" class="custom-control-label">Activo</label>
                                        </div>
                                        <small class="form-text text-muted">
                                            Desmarcar para ocultar esta opción del menú temporalmente
                                        </small>
                                    </div>
                                </div>
                                
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-plus mr-1"></i> Agregar Opción
                                    </button>
                                    <a href="index.php" class="btn btn-default">
                                        <i class="fas fa-times mr-1"></i> Cancelar
                                    </a>
                                    
                                    <div class="float-right">
                                        <span class="badge badge-info">
                                            <i class="fas fa-info-circle mr-1"></i>
                                            <?php echo count($main_options); ?> opciones principales existentes
                                        </span>
                                    </div>
                                </div>
                            </form>
                        </div>
                        
                        <!-- Panel de ayuda -->
                        <div class="card card-info">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-question-circle mr-1"></i>
                                    Ayuda y Ejemplos
                                </h3>
                            </div>
                            <div class="card-body">
                                <h5>Ejemplos de URLs:</h5>
                                <ul class="list-unstyled">
                                    <li><span class="badge badge-light">#services</span> - Sección de la misma página</li>
                                    <li><span class="badge badge-light">servicios.php</span> - Página interna</li>
                                    <li><span class="badge badge-light">https://google.com</span> - Enlace externo (marcar como externo)</li>
                                </ul>
                                
                                <h5>Iconos comunes:</h5>
                                <div class="d-flex flex-wrap gap-1 mb-2">
                                    <span class="badge badge-light"><i class="fas fa-home"></i> fas fa-home</span>
                                    <span class="badge badge-light"><i class="fas fa-cogs"></i> fas fa-cogs</span>
                                    <span class="badge badge-light"><i class="fas fa-mobile-alt"></i> fas fa-mobile-alt</span>
                                    <span class="badge badge-light"><i class="fas fa-envelope"></i> fas fa-envelope</span>
                                    <span class="badge badge-light"><i class="fas fa-users"></i> fas fa-users</span>
                                    <span class="badge badge-light"><i class="fas fa-shopping-cart"></i> fas fa-shopping-cart</span>
                                </div>
                                
                                <h5>Consejos:</h5>
                                <ul class="small pl-3">
                                    <li>Usa órdenes bajos (0, 1, 2) para opciones importantes</li>
                                    <li>Las subopciones aparecen en menús desplegables</li>
                                    <li>Puedes desactivar opciones sin eliminarlas</li>
                                    <li>Revisa siempre la vista previa del icono</li>
                                </ul>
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
        // Vista previa del icono
        $('#icon').on('keyup', function() {
            const iconClass = $(this).val().trim();
            const preview = $('#icon-preview');
            
            if (iconClass) {
                preview.html('<i class="' + iconClass + '"></i>');
            } else {
                preview.html('<i class="fas fa-question"></i>');
            }
        });
        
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
            
            // Validar que el título no esté vacío
            const title = $('#title').val().trim();
            if (!title) {
                alert('El título es obligatorio');
                return false;
            }
            
            return true;
        });
        
        // Auto-completar URL basado en el título
        $('#title').on('blur', function() {
            const title = $(this).val().trim();
            const urlField = $('#url');
            
            if (title && !urlField.val()) {
                // Crear una URL amigable basada en el título
                const friendlyUrl = title.toLowerCase()
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/(^-|-$)/g, '');
                
                urlField.val('#' + friendlyUrl);
            }
        });
    });
    </script>
</div>
</body>
</html>