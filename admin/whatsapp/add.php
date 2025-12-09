<?php
require_once '../../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAuth();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $country_code = strtolower(trim($_POST['country_code']));
    $country_name = trim($_POST['country_name']);
    $phone_number = trim($_POST['phone_number']);
    $flag_url = trim($_POST['flag_url']);
    $working_hours = trim($_POST['working_hours']);
    $display_order = intval($_POST['display_order']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    // Validaciones
    if (empty($country_code) || strlen($country_code) != 2) {
        $errors[] = 'El código de país debe tener exactamente 2 letras';
    }
    
    if (empty($country_name)) {
        $errors[] = 'El nombre del país es requerido';
    }
    
    if (empty($phone_number)) {
        $errors[] = 'El número de WhatsApp es requerido';
    }
    
    if (empty($working_hours)) {
        $working_hours = '8AM - 6PM';
    }
    
    // Si no se proporciona URL de bandera, generar una automática
    if (empty($flag_url)) {
        $flag_url = 'https://flagcdn.com/w40/' . $country_code . '.png';
    }
    
    // Verificar si el código de país ya existe
    $stmt = $pdo->prepare("SELECT id FROM whatsapp_buttons WHERE country_code = ?");
    $stmt->execute([$country_code]);
    if ($stmt->fetch()) {
        $errors[] = 'Ya existe un botón para este código de país';
    }
    
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO whatsapp_buttons (country_code, country_name, phone_number, flag_url, working_hours, display_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$country_code, $country_name, $phone_number, $flag_url, $working_hours, $display_order, $is_active]);
            
            $_SESSION['success_message'] = 'Botón de WhatsApp agregado correctamente';
            header('Location: index.php');
            exit();
        } catch (PDOException $e) {
            $errors[] = 'Error al agregar el botón: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Agregar Botón WhatsApp - GD solutions Admin</title>
    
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
                        <h1>Agregar Botón de WhatsApp</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="index.php">WhatsApp</a></li>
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
                                <h3 class="card-title">Información del Botón</h3>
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
                                        <label for="country_code">Código de País (2 letras) *</label>
                                        <input type="text" class="form-control" id="country_code" name="country_code" placeholder="ni" value="<?php echo isset($_POST['country_code']) ? htmlspecialchars($_POST['country_code']) : ''; ?>" maxlength="2" required>
                                        <small class="form-text text-muted">Ej: ni, cr, pa, es, mx</small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="country_name">Nombre del País *</label>
                                        <input type="text" class="form-control" id="country_name" name="country_name" placeholder="Nicaragua" value="<?php echo isset($_POST['country_name']) ? htmlspecialchars($_POST['country_name']) : ''; ?>" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="phone_number">Número de WhatsApp *</label>
                                        <input type="text" class="form-control" id="phone_number" name="phone_number" placeholder="50588888888" value="<?php echo isset($_POST['phone_number']) ? htmlspecialchars($_POST['phone_number']) : ''; ?>" required>
                                        <small class="form-text text-muted">Número sin el signo +, incluyendo código de país</small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="flag_url">URL de la Bandera</label>
                                        <input type="url" class="form-control" id="flag_url" name="flag_url" placeholder="https://flagcdn.com/w40/ni.png" value="<?php echo isset($_POST['flag_url']) ? htmlspecialchars($_POST['flag_url']) : ''; ?>">
                                        <small class="form-text text-muted">Dejar vacío para generación automática</small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="working_hours">Horario de Atención</label>
                                        <input type="text" class="form-control" id="working_hours" name="working_hours" placeholder="8AM - 6PM" value="<?php echo isset($_POST['working_hours']) ? htmlspecialchars($_POST['working_hours']) : '8AM - 6PM'; ?>">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="display_order">Orden de Visualización</label>
                                        <input type="number" class="form-control" id="display_order" name="display_order" value="<?php echo isset($_POST['display_order']) ? htmlspecialchars($_POST['display_order']) : '0'; ?>" min="0">
                                    </div>
                                    
                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox">
                                            <input class="custom-control-input" type="checkbox" id="is_active" name="is_active" value="1" <?php echo (!isset($_POST['is_active']) || $_POST['is_active']) ? 'checked' : ''; ?>>
                                            <label for="is_active" class="custom-control-label">Activo</label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">Guardar Botón</button>
                                    <a href="index.php" class="btn btn-default">Cancelar</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script>
    $(function () {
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