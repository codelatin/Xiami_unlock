<?php
require_once '../../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAuth();

// Cambiar estado de método de pago
if (isset($_GET['toggle_method'])) {
    $id = intval($_GET['id']);
    
    $stmt = $pdo->prepare("SELECT is_active FROM payment_methods WHERE id = ?");
    $stmt->execute([$id]);
    $method = $stmt->fetch();
    
    if ($method) {
        $new_status = $method['is_active'] ? 0 : 1;
        $pdo->prepare("UPDATE payment_methods SET is_active = ? WHERE id = ?")->execute([$new_status, $id]);
        $_SESSION['success_message'] = 'Estado del método de pago actualizado';
    }
    
    header('Location: index.php');
    exit();
}

// Cambiar estado de banco
if (isset($_GET['toggle_bank'])) {
    $id = intval($_GET['id']);
    
    $stmt = $pdo->prepare("SELECT is_active FROM payment_banks WHERE id = ?");
    $stmt->execute([$id]);
    $bank = $stmt->fetch();
    
    if ($bank) {
        $new_status = $bank['is_active'] ? 0 : 1;
        $pdo->prepare("UPDATE payment_banks SET is_active = ? WHERE id = ?")->execute([$new_status, $id]);
        $_SESSION['success_message'] = 'Estado del banco actualizado';
    }
    
    header('Location: index.php');
    exit();
}

// Obtener métodos de pago
$payment_methods = $pdo->query("
    SELECT pm.*, COUNT(pb.id) as banks_count 
    FROM payment_methods pm 
    LEFT JOIN payment_banks pb ON pm.id = pb.payment_method_id 
    GROUP BY pm.id 
    ORDER BY pm.name
")->fetchAll();

// Obtener bancos
$banks = $pdo->query("
    SELECT pb.*, pm.name as payment_method_name 
    FROM payment_banks pb 
    JOIN payment_methods pm ON pb.payment_method_id = pm.id 
    ORDER BY pm.name, pb.bank_name
")->fetchAll();

// Agrupar bancos por método de pago
$banks_by_method = [];
foreach ($banks as $bank) {
    $banks_by_method[$bank['payment_method_id']][] = $bank;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestión de Métodos de Pago - GD solutions Admin</title>
    
    <?php include '../includes/header.php'; ?>
    <style>
    .country-flag {
        width: 20px;
        height: 15px;
        display: inline-block;
        margin-right: 2px;
        vertical-align: middle;
    }
    .bank-logo {
        width: 40px;
        height: 40px;
        object-fit: contain;
        border-radius: 4px;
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
                        <h1>Gestión de Métodos de Pago</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Métodos de Pago</li>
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
                
                <div class="row">
                    <!-- Métodos de Pago -->
                    <div class="col-md-6">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">Métodos de Pago</h3>
                                <div class="card-tools">
                                    <a href="add_method.php" class="btn btn-sm btn-success">
                                        <i class="fas fa-plus mr-1"></i> Nuevo Método
                                    </a>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Método</th>
                                            <th>Países</th>
                                            <th>Bancos</th>
                                            <th>Estado</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($payment_methods as $method): ?>
                                        <tr>
                                            <td>
                                                <div class="font-weight-bold"><?php echo htmlspecialchars($method['name']); ?></div>
                                                <small class="text-muted"><?php echo htmlspecialchars($method['code']); ?></small>
                                            </td>
                                            <!--td>
                                                <?php 
                                                $countries = json_decode($method['countries'] ?? '[]', true);
                                                foreach ($countries as $country): 
                                                ?>
                                                <span class="badge badge-light mr-1"><?php echo $country; ?></span>
                                                <?php endforeach; ?>
                                            </td-->
                                            <td>
                                                <span class="badge badge-info"><?php echo $method['banks_count']; ?> bancos</span>
                                            </td>
                                            <td>
                                                <span class="badge badge-<?php echo $method['is_active'] ? 'success' : 'danger'; ?>">
                                                    <?php echo $method['is_active'] ? 'Activo' : 'Inactivo'; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="edit_method.php?id=<?php echo $method['id']; ?>" class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="index.php?toggle_method&id=<?php echo $method['id']; ?>" class="btn btn-sm btn-<?php echo $method['is_active'] ? 'secondary' : 'success'; ?>">
                                                    <i class="fas fa-<?php echo $method['is_active'] ? 'eye-slash' : 'eye'; ?>"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Bancos -->
                    <div class="col-md-6">
                        <div class="card card-info">
                            <div class="card-header">
                                <h3 class="card-title">Bancos para Transferencias</h3>
                                <div class="card-tools">
                                    <a href="add_bank.php" class="btn btn-sm btn-success">
                                        <i class="fas fa-plus mr-1"></i> Nuevo Banco
                                    </a>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Banco</th>
                                            <th>Método</th>
                                            <th>Cuenta</th>
                                            <th>Estado</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($banks as $bank): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <?php if ($bank['logo_url']): ?>
                                                    <img src="<?php echo htmlspecialchars($bank['logo_url']); ?>" 
                                                         alt="<?php echo htmlspecialchars($bank['bank_name']); ?>" 
                                                         class="bank-logo mr-2">
                                                    <?php endif; ?>
                                                    <div>
                                                        <div class="font-weight-bold"><?php echo htmlspecialchars($bank['bank_name']); ?></div>
                                                        <small class="text-muted"><?php echo htmlspecialchars($bank['account_holder']); ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge badge-light"><?php echo htmlspecialchars($bank['payment_method_name']); ?></span>
                                            </td>
                                            <td>
                                                <small class="text-monospace"><?php echo htmlspecialchars($bank['account_number']); ?></small>
                                                <br>
                                                <span class="badge badge-secondary"><?php echo ucfirst($bank['account_type']); ?></span>
                                            </td>
                                            <td>
                                                <span class="badge badge-<?php echo $bank['is_active'] ? 'success' : 'danger'; ?>">
                                                    <?php echo $bank['is_active'] ? 'Activo' : 'Inactivo'; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="edit_bank.php?id=<?php echo $bank['id']; ?>" class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="index.php?toggle_bank&id=<?php echo $bank['id']; ?>" class="btn btn-sm btn-<?php echo $bank['is_active'] ? 'secondary' : 'success'; ?>">
                                                    <i class="fas fa-<?php echo $bank['is_active'] ? 'eye-slash' : 'eye'; ?>"></i>
                                                </a>
                                                <a href="delete_bank.php?id=<?php echo $bank['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar este banco?')">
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

                <!-- Estadísticas -->
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="card card-secondary">
                            <div class="card-header">
                                <h3 class="card-title">Estadísticas de Métodos de Pago</h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3 col-6">
                                        <div class="info-box bg-info">
                                            <span class="info-box-icon"><i class="fas fa-credit-card"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text">Métodos Activos</span>
                                                <span class="info-box-number">
                                                    <?php echo count(array_filter($payment_methods, fn($m) => $m['is_active'])); ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <div class="info-box bg-success">
                                            <span class="info-box-icon"><i class="fas fa-university"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text">Bancos Activos</span>
                                                <span class="info-box-number">
                                                    <?php echo count(array_filter($banks, fn($b) => $b['is_active'])); ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <div class="info-box bg-warning">
                                            <span class="info-box-icon"><i class="fas fa-globe-americas"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text">Países Soportados</span>
                                                <span class="info-box-number">
                                                    <?php
                                                    $all_countries = [];
                                                    foreach ($payment_methods as $method) {
                                                        $countries = json_decode($method['countries'] ?? '[]', true);
                                                        $all_countries = array_merge($all_countries, $countries);
                                                    }
                                                    echo count(array_unique($all_countries));
                                                    ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <div class="info-box bg-primary">
                                            <span class="info-box-icon"><i class="fas fa-money-bill-wave"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text">Total Métodos</span>
                                                <span class="info-box-number">
                                                    <?php echo count($payment_methods); ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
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
        $('.table').DataTable({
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