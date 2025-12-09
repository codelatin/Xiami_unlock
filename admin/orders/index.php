<?php
require_once '../../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAuth();

// Cambiar estado de la orden
if (isset($_GET['update_status'])) {
    $order_id = intval($_GET['order_id']);
    $new_status = $_GET['status'];
    
    // Validar el estado
    $valid_statuses = ['pending', 'processing', 'completed', 'cancelled'];
    if (in_array($new_status, $valid_statuses)) {
        $stmt = $pdo->prepare("UPDATE orders SET status = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$new_status, $order_id]);
        $_SESSION['success_message'] = 'Estado de la orden actualizado';
    } else {
        $_SESSION['error_message'] = 'Estado no válido';
    }
    
    header('Location: index.php');
    exit();
}

// Filtrar órdenes por estado
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';
$where_clause = '';
$params = [];

if ($status_filter !== 'all') {
    $where_clause = 'WHERE o.status = ?';
    $params[] = $status_filter;
}

// Obtener órdenes con información de cliente
$query = "SELECT o.*, 
          COUNT(oi.id) as items_count,
          SUM(oi.quantity) as total_quantity
          FROM orders o 
          LEFT JOIN order_items oi ON o.id = oi.order_id 
          $where_clause 
          GROUP BY o.id 
          ORDER BY o.created_at DESC";
          
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Contadores para los badges
$counts_query = "SELECT status, COUNT(*) as count FROM orders GROUP BY status";
$status_counts = $pdo->query($counts_query)->fetchAll(PDO::FETCH_ASSOC);

$status_counts_map = [];
foreach ($status_counts as $count) {
    $status_counts_map[$count['status']] = $count['count'];
}

$total_orders = array_sum($status_counts_map);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestión de Órdenes - GD solutions Admin</title>
    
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
                        <h1>Gestión de Órdenes</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Órdenes</li>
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
                
                <!-- Filtros y Estadísticas -->
                <div class="row mb-4">
                    <div class="col-md-8">
                        <div class="btn-group">
                            <a href="?status=all" class="btn btn-<?php echo $status_filter == 'all' ? 'primary' : 'outline-primary'; ?>">
                                Todas <span class="badge badge-light"><?php echo $total_orders; ?></span>
                            </a>
                            <a href="?status=pending" class="btn btn-<?php echo $status_filter == 'pending' ? 'warning' : 'outline-warning'; ?>">
                                Pendientes <span class="badge badge-light"><?php echo $status_counts_map['pending'] ?? 0; ?></span>
                            </a>
                            <a href="?status=processing" class="btn btn-<?php echo $status_filter == 'processing' ? 'info' : 'outline-info'; ?>">
                                Procesando <span class="badge badge-light"><?php echo $status_counts_map['processing'] ?? 0; ?></span>
                            </a>
                            <a href="?status=completed" class="btn btn-<?php echo $status_filter == 'completed' ? 'success' : 'outline-success'; ?>">
                                Completadas <span class="badge badge-light"><?php echo $status_counts_map['completed'] ?? 0; ?></span>
                            </a>
                            <a href="?status=cancelled" class="btn btn-<?php echo $status_filter == 'cancelled' ? 'danger' : 'outline-danger'; ?>">
                                Canceladas <span class="badge badge-light"><?php echo $status_counts_map['cancelled'] ?? 0; ?></span>
                            </a>
                        </div>
                    </div>
                    
                    <div class="col-md-4 text-right">
                        <div class="input-group">
                            <input type="text" id="searchOrders" class="form-control" placeholder="Buscar orden...">
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary" type="button">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Lista de Órdenes -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Lista de Órdenes</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="ordersTable" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Cliente</th>
                                        <th>Productos</th>
                                        <th>Total</th>
                                        <th>Estado</th>
                                        <th>Fecha</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td>#<?php echo $order['id']; ?></td>
                                        <td>
                                            <div class="user-info">
                                                <div class="font-weight-bold"><?php echo htmlspecialchars($order['first_name'] . ' ' . $order['last_name']); ?></div>
                                                <div class="text-muted small"><?php echo htmlspecialchars($order['email']); ?></div>
                                                <div class="text-muted small"><?php echo htmlspecialchars($order['phone']); ?></div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge badge-info"><?php echo $order['items_count']; ?> productos</span>
                                            <span class="badge badge-secondary"><?php echo $order['total_quantity']; ?> unidades</span>
                                        </td>
                                        <td>
                                            <span class="font-weight-bold">$<?php echo number_format($order['total_amount'], 2); ?></span>
                                        </td>
                                        <td>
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
                                        </td>
                                        <td>
                                            <div class="small text-muted">
                                                <?php echo date('d/m/Y', strtotime($order['created_at'])); ?>
                                            </div>
                                            <div class="small text-muted">
                                                <?php echo date('H:i', strtotime($order['created_at'])); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="view.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-info" title="Ver detalles">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-sm btn-secondary dropdown-toggle" data-toggle="dropdown">
                                                    <i class="fas fa-cog"></i>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <h6 class="dropdown-header">Cambiar Estado</h6>
                                                    <a class="dropdown-item" href="?update_status&order_id=<?php echo $order['id']; ?>&status=pending">
                                                        <i class="fas fa-clock text-warning mr-2"></i> Pendiente
                                                    </a>
                                                    <a class="dropdown-item" href="?update_status&order_id=<?php echo $order['id']; ?>&status=processing">
                                                        <i class="fas fa-sync-alt text-info mr-2"></i> Procesando
                                                    </a>
                                                    <a class="dropdown-item" href="?update_status&order_id=<?php echo $order['id']; ?>&status=completed">
                                                        <i class="fas fa-check-circle text-success mr-2"></i> Completada
                                                    </a>
                                                    <a class="dropdown-item" href="?update_status&order_id=<?php echo $order['id']; ?>&status=cancelled">
                                                        <i class="fas fa-times-circle text-danger mr-2"></i> Cancelada
                                                    </a>
                                                    <div class="dropdown-divider"></div>
                                                    <a class="dropdown-item text-danger" href="#" onclick="confirmDelete(<?php echo $order['id']; ?>)">
                                                        <i class="fas fa-trash mr-2"></i> Eliminar
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script>
    $(function () {
        $('#ordersTable').DataTable({
            "responsive": true,
            "autoWidth": false,
            "order": [[0, 'desc']],
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Spanish.json"
            }
        });
        
        // Búsqueda en tiempo real
        $('#searchOrders').on('keyup', function() {
            $('#ordersTable').DataTable().search(this.value).draw();
        });
    });
    
    function confirmDelete(orderId) {
        if (confirm('¿Estás seguro de que deseas eliminar esta orden? Esta acción no se puede deshacer.')) {
            window.location.href = 'delete.php?id=' + orderId;
        }
    }
    </script>
</div>
</body>
</html>