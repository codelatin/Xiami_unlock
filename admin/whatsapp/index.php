<?php
require_once '../../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAuth();

// Eliminar botón
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    $stmt = $pdo->prepare("SELECT * FROM whatsapp_buttons WHERE id = ?");
    $stmt->execute([$id]);
    
    if ($stmt->fetch()) {
        $pdo->prepare("DELETE FROM whatsapp_buttons WHERE id = ?")->execute([$id]);
        $_SESSION['success_message'] = 'Botón de WhatsApp eliminado correctamente';
    } else {
        $_SESSION['error_message'] = 'Botón no encontrado';
    }
    
    header('Location: index.php');
    exit();
}

// Cambiar estado
if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    
    $stmt = $pdo->prepare("SELECT is_active FROM whatsapp_buttons WHERE id = ?");
    $stmt->execute([$id]);
    $button = $stmt->fetch();
    
    if ($button) {
        $new_status = $button['is_active'] ? 0 : 1;
        $pdo->prepare("UPDATE whatsapp_buttons SET is_active = ? WHERE id = ?")->execute([$new_status, $id]);
        $_SESSION['success_message'] = 'Estado actualizado';
    }
    
    header('Location: index.php');
    exit();
}

// Obtener todos los botones
$buttons = $pdo->query("SELECT * FROM whatsapp_buttons ORDER BY display_order, country_name")->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestión de WhatsApp - GD solutions Admin</title>
    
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
                        <h1>Gestión de WhatsApp</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">WhatsApp</li>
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
                                <h3 class="card-title">Agregar Botón de WhatsApp</h3>
                            </div>
                            
                            <form action="add.php" method="post">
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="country_code">Código de País (2 letras)</label>
                                        <input type="text" class="form-control" id="country_code" name="country_code" placeholder="Ej: ni, cr, pa" maxlength="2" required>
                                        <small class="form-text text-muted">Código de 2 letras del país (ISO 3166-1 alpha-2)</small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="country_name">Nombre del País</label>
                                        <input type="text" class="form-control" id="country_name" name="country_name" placeholder="Ej: Nicaragua" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="phone_number">Número de WhatsApp</label>
                                        <input type="text" class="form-control" id="phone_number" name="phone_number" placeholder="50588888888" required>
                                        <small class="form-text text-muted">Número sin el signo +, incluyendo código de país</small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="flag_url">URL de la Bandera</label>
                                        <input type="url" class="form-control" id="flag_url" name="flag_url" placeholder="https://flagcdn.com/w40/ni.png">
                                        <small class="form-text text-muted">Dejar vacío para usar bandera automática</small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="working_hours">Horario de Atención</label>
                                        <input type="text" class="form-control" id="working_hours" name="working_hours" placeholder="8AM - 6PM" value="8AM - 6PM">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="display_order">Orden de Visualización</label>
                                        <input type="number" class="form-control" id="display_order" name="display_order" value="0" min="0">
                                    </div>
                                    
                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox">
                                            <input class="custom-control-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
                                            <label for="is_active" class="custom-control-label">Activo</label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">Guardar Botón</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Botones de WhatsApp Configurados</h3>
                            </div>
                            <div class="card-body">
                                <table id="whatsappTable" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Bandera</th>
                                            <th>País</th>
                                            <th>Número</th>
                                            <th>Horario</th>
                                            <th>Orden</th>
                                            <th>Estado</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($buttons as $button): ?>
                                        <tr>
                                            <td>
                                                <img src="<?php echo htmlspecialchars($button['flag_url'] ?: 'https://flagcdn.com/w40/' . $button['country_code'] . '.png'); ?>" alt="<?php echo htmlspecialchars($button['country_name']); ?>" style="width: 30px; height: 20px; object-fit: cover;" class="img-thumbnail">
                                            </td>
                                            <td><?php echo htmlspecialchars($button['country_name']); ?></td>
                                            <td>+<?php echo htmlspecialchars($button['phone_number']); ?></td>
                                            <td><?php echo htmlspecialchars($button['working_hours']); ?></td>
                                            <td><?php echo $button['display_order']; ?></td>
                                            <td>
                                                <span class="badge badge-<?php echo $button['is_active'] ? 'success' : 'danger'; ?>">
                                                    <?php echo $button['is_active'] ? 'Activo' : 'Inactivo'; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="edit.php?id=<?php echo $button['id']; ?>" class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="index.php?toggle=<?php echo $button['id']; ?>" class="btn btn-sm btn-<?php echo $button['is_active'] ? 'secondary' : 'success'; ?>">
                                                    <i class="fas fa-<?php echo $button['is_active'] ? 'eye-slash' : 'eye'; ?>"></i>
                                                </a>
                                                <a href="index.php?delete=<?php echo $button['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de eliminar este botón?')">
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
        $('#whatsappTable').DataTable({
            "responsive": true,
            "autoWidth": false,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Spanish.json"
            },
            "order": [[4, 'asc']]
        });
        
        // Generar URL de bandera automáticamente
        $('#country_code').on('change', function() {
            const countryCode = $(this).val().toLowerCase();
            if (countryCode && !$('#flag_url').val()) {
                $('#flag_url').val('https://flagcdn.com/w40/' + countryCode + '.png');
            }
        });
    });
    </script>
</div>
</body>
</html>