<?php
require_once '../../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAuth();

// Eliminar slide
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    $stmt = $pdo->prepare("SELECT * FROM carousel_slides WHERE id = ?");
    $stmt->execute([$id]);
    
    if ($stmt->fetch()) {
        $pdo->prepare("DELETE FROM carousel_slides WHERE id = ?")->execute([$id]);
        $_SESSION['success_message'] = 'Slide eliminado correctamente';
    } else {
        $_SESSION['error_message'] = 'Slide no encontrado';
    }
    
    header('Location: index.php');
    exit();
}

// Cambiar estado de slide
if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    
    $stmt = $pdo->prepare("SELECT is_active FROM carousel_slides WHERE id = ?");
    $stmt->execute([$id]);
    $slide = $stmt->fetch();
    
    if ($slide) {
        $new_status = $slide['is_active'] ? 0 : 1;
        $pdo->prepare("UPDATE carousel_slides SET is_active = ? WHERE id = ?")->execute([$new_status, $id]);
        $_SESSION['success_message'] = 'Estado del slide actualizado';
    }
    
    header('Location: index.php');
    exit();
}

// Obtener todos los slides
$slides = $pdo->query("SELECT * FROM carousel_slides ORDER BY display_order, created_at DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestión de Slides - GD solutions Admin</title>
    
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
                        <h1>Gestión de Slides</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Slides</li>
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
                                <h3 class="card-title">Agregar Nuevo Slide</h3>
                            </div>
                            
                            <form action="add.php" method="post">
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="title">Título del Slide</label>
                                        <input type="text" class="form-control" id="title" name="title" placeholder="Ej: Servicios Profesionales de IMEI" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="subtitle">Subtítulo</label>
                                        <input type="text" class="form-control" id="subtitle" name="subtitle" placeholder="Ej: Desbloquea tu dispositivo de forma rápida y segura">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="image">URL de la Imagen</label>
                                        <input type="url" class="form-control" id="image" name="image" placeholder="https://images.unsplash.com/..." required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="button_text">Texto del Botón</label>
                                        <input type="text" class="form-control" id="button_text" name="button_text" placeholder="Ej: Ver Servicios">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="button_link">Enlace del Botón</label>
                                        <input type="url" class="form-control" id="button_link" name="button_link" placeholder="Ej: #products">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="display_order">Orden de Visualización</label>
                                        <input type="number" class="form-control" id="display_order" name="display_order" value="0" min="0">
                                    </div>
                                    
                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox">
                                            <input class="custom-control-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
                                            <label for="is_active" class="custom-control-label">Slide Activo</label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">Guardar Slide</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Lista de Slides</h3>
                            </div>
                            <div class="card-body">
                                <table id="slidesTable" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Imagen</th>
                                            <th>Título</th>
                                            <th>Orden</th>
                                            <th>Estado</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($slides as $slide): ?>
                                        <tr>
                                            <td>
                                                <img src="<?php echo htmlspecialchars($slide['image']); ?>" alt="<?php echo htmlspecialchars($slide['title']); ?>" style="width: 80px; height: 50px; object-fit: cover;" class="img-thumbnail">
                                            </td>
                                            <td><?php echo htmlspecialchars($slide['title']); ?></td>
                                            <td><?php echo $slide['display_order']; ?></td>
                                            <td>
                                                <span class="badge badge-<?php echo $slide['is_active'] ? 'success' : 'danger'; ?>">
                                                    <?php echo $slide['is_active'] ? 'Activo' : 'Inactivo'; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="edit.php?id=<?php echo $slide['id']; ?>" class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="index.php?toggle=<?php echo $slide['id']; ?>" class="btn btn-sm btn-<?php echo $slide['is_active'] ? 'secondary' : 'success'; ?>">
                                                    <i class="fas fa-<?php echo $slide['is_active'] ? 'eye-slash' : 'eye'; ?>"></i>
                                                </a>
                                                <a href="index.php?delete=<?php echo $slide['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de eliminar este slide?')">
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
        $('#slidesTable').DataTable({
            "responsive": true,
            "autoWidth": false,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Spanish.json"
            }
        });
    });
    </script>
</div>
</body>
</html>