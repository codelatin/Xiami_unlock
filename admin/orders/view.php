<?php
require_once '../../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAuth();

// Obtener ID de la orden
$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Obtener información de la orden
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    $_SESSION['error_message'] = 'Orden no encontrada';
    header('Location: index.php');
    exit();
}

// Obtener items de la orden
$stmt = $pdo->prepare("SELECT oi.*, p.image_url 
                      FROM order_items oi 
                      LEFT JOIN products p ON oi.product_id = p.id 
                      WHERE oi.order_id = ?");
$stmt->execute([$order_id]);
$order_items = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Orden #<?php echo $order_id; ?> - GD solutions Admin</title>
    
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
                        <h1>Orden #<?php echo $order_id; ?></h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="index.php">Órdenes</a></li>
                            <li class="breadcrumb-item active">Detalles</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6">
                        <!-- Información del Cliente -->
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">Información del Cliente</h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>Nombre:</strong><br>
                                        <?php echo htmlspecialchars($order['first_name'] . ' ' . $order['last_name']); ?>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Email:</strong><br>
                                        <a href="mailto:<?php echo htmlspecialchars($order['email']); ?>">
                                            <?php echo htmlspecialchars($order['email']); ?>
                                        </a>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <strong>Teléfono:</strong><br>
                                        <a href="https://wa.me/<?php echo htmlspecialchars($order['phone']); ?>">
                                            <?php echo htmlspecialchars($order['phone']); ?>
                                        </a>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Método de Pago:</strong><br>
                                        <?php 
                                        $payment_methods = [
                                            'paypal' => 'PayPal',
                                            'transfer' => 'Transferencia Bancaria',
                                            'cash' => 'Efectivo'
                                        ];
                                        echo $payment_methods[$order['payment_method']] ?? $order['payment_method'];
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Información de la Orden -->
                        <div class="card card-info">
                            <div class="card-header">
                                <h3 class="card-title">Información de la Orden</h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>Estado:</strong><br>
                                        <span class="badge badge-<?php 
                                            switch($order['status']) {
                                                case 'pending': echo 'warning'; break;
                                                case 'processing': echo 'info'; break;
                                                case 'completed': echo 'success'; break;
                                                case 'cancelled': echo 'danger'; break;
                                                default: echo 'secondary';
                                            }
                                        ?>">
                                            <?php 
                                            $status_labels = [
                                                'pending' => 'Pendiente',
                                                'processing' => 'Procesando',
                                                'completed' => 'Completada',
                                                'cancelled' => 'Cancelada'
                                            ];
                                            echo $status_labels[$order['status']] ?? $order['status']; 
                                            ?>
                                        </span>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Fecha:</strong><br>
                                        <?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <strong>Subtotal:</strong><br>
                                        $<?php echo number_format($order['subtotal'], 2); ?>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>IVA (16%):</strong><br>
                                        $<?php echo number_format($order['tax'], 2); ?>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-12">
                                        <strong>Total:</strong><br>
                                        <h4 class="text-success">$<?php echo number_format($order['total_amount'], 2); ?></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <!-- Productos de la Orden -->
                        <div class="card card-success">
                            <div class="card-header">
                                <h3 class="card-title">Productos</h3>
                            </div>
                            <div class="card-body p-0">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Producto</th>
                                            <th>Precio</th>
                                            <th>Cantidad</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($order_items as $item): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <?php if ($item['image_url']): ?>
                                                    <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>" class="img-thumbnail mr-2" style="width: 40px; height: 40px; object-fit: cover;">
                                                    <?php endif; ?>
                                                    <div>
                                                        <div class="font-weight-bold"><?php echo htmlspecialchars($item['product_name']); ?></div>
                                                        <small class="text-muted">ID: <?php echo $item['product_id']; ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>$<?php echo number_format($item['price'], 2); ?></td>
                                            <td><?php echo $item['quantity']; ?></td>
                                            <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="3" class="text-right font-weight-bold">Subtotal:</td>
                                            <td class="font-weight-bold">$<?php echo number_format($order['subtotal'], 2); ?></td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" class="text-right font-weight-bold">IVA (16%):</td>
                                            <td class="font-weight-bold">$<?php echo number_format($order['tax'], 2); ?></td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" class="text-right font-weight-bold">Total:</td>
                                            <td class="font-weight-bold text-success">$<?php echo number_format($order['total_amount'], 2); ?></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                        <!-- Acciones -->
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Acciones</h3>
                            </div>
                            <div class="card-body">
                                <div class="btn-group">
                                    <a href="index.php" class="btn btn-default">
                                        <i class="fas fa-arrow-left mr-1"></i> Volver
                                    </a>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown">
                                            <i class="fas fa-cog mr-1"></i> Cambiar Estado
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="index.php?update_status&order_id=<?php echo $order_id; ?>&status=pending">
                                                <i class="fas fa-clock text-warning mr-2"></i> Pendiente
                                            </a>
                                            <a class="dropdown-item" href="index.php?update_status&order_id=<?php echo $order_id; ?>&status=processing">
                                                <i class="fas fa-sync-alt text-info mr-2"></i> Procesando
                                            </a>
                                            <a class="dropdown-item" href="index.php?update_status&order_id=<?php echo $order_id; ?>&status=completed">
                                                <i class="fas fa-check-circle text-success mr-2"></i> Completada
                                            </a>
                                            <a class="dropdown-item" href="index.php?update_status&order_id=<?php echo $order_id; ?>&status=cancelled">
                                                <i class="fas fa-times-circle text-danger mr-2"></i> Cancelada
                                            </a>
                                        </div>
                                    </div>
                                    <a href="#" class="btn btn-info" onclick="window.print()">
                                        <i class="fas fa-print mr-1"></i> Imprimir
                                    </a>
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