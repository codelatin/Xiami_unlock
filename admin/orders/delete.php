<?php
require_once '../../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAuth();

// Obtener ID de la orden
$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($order_id) {
    try {
        // Iniciar transacción
        $pdo->beginTransaction();
        
        // Eliminar items de la orden
        $stmt = $pdo->prepare("DELETE FROM order_items WHERE order_id = ?");
        $stmt->execute([$order_id]);
        
        // Eliminar la orden
        $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
        $stmt->execute([$order_id]);
        
        $pdo->commit();
        
        $_SESSION['success_message'] = 'Orden eliminada correctamente';
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error_message'] = 'Error al eliminar la orden: ' . $e->getMessage();
    }
} else {
    $_SESSION['error_message'] = 'ID de orden no válido';
}

header('Location: index.php');
exit();
?>