<?php
require_once '../../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAuth();

// Eliminar categoría
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Verificar si existe y no tiene productos asociados
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    $category = $stmt->fetch();
    
    if ($category) {
        // Verificar si hay productos usando esta categoría
        $product_count = $pdo->prepare("SELECT COUNT(*) FROM products WHERE category_id = ?");
        $product_count->execute([$id]);
        $count = $product_count->fetchColumn();
        
        if ($count > 0) {
            $_SESSION['error_message'] = 'No se puede eliminar la categoría porque tiene productos asociados';
        } else {
            $pdo->prepare("DELETE FROM categories WHERE id = ?")->execute([$id]);
            $_SESSION['success_message'] = 'Categoría eliminada correctamente';
        }
    } else {
        $_SESSION['error_message'] = 'Categoría no encontrada';
    }
    
    header('Location: index.php');
    exit();
}

// Cambiar estado de categoría
if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    
    $stmt = $pdo->prepare("SELECT is_active FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    $category = $stmt->fetch();
    
    if ($category) {
        $new_status = $category['is_active'] ? 0 : 1;
        $pdo->prepare("UPDATE categories SET is_active = ? WHERE id = ?")->execute([$new_status, $id]);
        $_SESSION['success_message'] = 'Estado de categoría actualizado';
    }
    
    header('Location: index.php');
    exit();
}

// Obtener todas las categorías
$categories = $pdo->query("SELECT c.*, 
                          (SELECT COUNT(*) FROM products WHERE category_id = c.id) as product_count
                          FROM categories c 
                          ORDER BY name")->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestión de Categorías - GD solutions Admin</title>
    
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
                        <h1>Gestión de Categorías</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Categorías</li>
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
                    <div class="col-md-4">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">Agregar Nueva Categoría</h3>
                            </div>
                            
                            <form action="add.php" method="post">
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="name">Nombre de la Categoría</label>
                                        <input type="text" class="form-control" id="name" name="name" placeholder="Ej: iCloud" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="slug">Slug (URL)</label>
                                        <input type="text" class="form-control" id="slug" name="slug" placeholder="Ej: icloud" required>
                                        <small class="form-text text-muted">Usar solo letras minúsculas, números y guiones</small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="description">Descripción</label>
                                        <textarea class="form-control" id="description" name="description" rows="3" placeholder="Descripción de la categoría..."></textarea>
                                    </div>
                                </div>
                                
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">Guardar Categoría</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Lista de Categorías</h3>
                            </div>
                            <div class="card-body">
                                <table id="categoriesTable" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Nombre</th>
                                            <th>Slug</th>
                                            <th>Productos</th>
                                            <th>Estado</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($categories as $category): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($category['name']); ?></td>
                                            <td><?php echo htmlspecialchars($category['slug']); ?></td>
                                            <td>
                                                <span class="badge badge-info"><?php echo $category['product_count']; ?> productos</span>
                                            </td>
                                            <td>
                                                <span class="badge badge-<?php echo $category['is_active'] ? 'success' : 'danger'; ?>">
                                                    <?php echo $category['is_active'] ? 'Activa' : 'Inactiva'; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="edit.php?id=<?php echo $category['id']; ?>" class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="index.php?toggle=<?php echo $category['id']; ?>" class="btn btn-sm btn-<?php echo $category['is_active'] ? 'secondary' : 'success'; ?>">
                                                    <i class="fas fa-<?php echo $category['is_active'] ? 'eye-slash' : 'eye'; ?>"></i>
                                                </a>
                                                <a href="index.php?delete=<?php echo $category['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de eliminar esta categoría?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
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
        $('#categoriesTable').DataTable({
            "responsive": true,
            "autoWidth": false,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Spanish.json"
            }
        });
        
        // Generar slug automáticamente desde el nombre
        $('#name').on('keyup', function() {
            const name = $(this).val();
            const slug = name.toLowerCase()
                .replace(/[^a-z0-9 -]/g, '') // remove invalid chars
                .replace(/\s+/g, '-') // replace spaces with -
                .replace(/-+/g, '-'); // collapse multiple dashes
            $('#slug').val(slug);
        });
    });
    </script>
</div>
</body>
</html>