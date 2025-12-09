<?php
session_start();
require_once 'config/database.php';

// Verificar si hay un ID de orden
if (!isset($_GET['order_id'])) {
    header('Location: index.php');
    exit();
}

$order_id = intval($_GET['order_id']);

// Obtener información de la orden
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    header('Location: index.php');
    exit();
}

// Obtener items de la orden
$stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt->execute([$order_id]);
$order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = 'Confirmación de Pedido - XIAOMIUNLOCK';
?>

<?php require_once 'header.php'; ?>

<main class="pt-20">
    <div class="container mx-auto px-4 py-12">
        <div class="max-w-3xl mx-auto text-center">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-8">
                <div class="flex items-center justify-center">
                    <i class="fas fa-check-circle text-green-500 text-3xl mr-3"></i>
                    <div>
                        <!--h2 class="text-2xl font-bold">¡Pago Completado Exitosamente!</h2-->
                        <p class="text-green-600">Tu pedido ha sido procesado correctamente.</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                <h3 class="text-xl font-bold mb-6">Detalles de tu Pedido</h3>
                
                <div class="grid grid-cols-2 gap-4 text-left mb-6">
                    <div>
                        <p class="text-gray-600">Número de Pedido:</p>
                        <p class="font-semibold">#<?php echo $order['id']; ?></p>
                    </div>
                    <div>
                        <p class="text-gray-600">Fecha:</p>
                        <p class="font-semibold"><?php echo date('d/m/Y', strtotime($order['created_at'])); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-600">Total:</p>
                        <p class="font-semibold">$<?php echo number_format($order['total_amount'], 2); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-600">Estado:</p>
                        <p class="font-semibold text-green-600"><?php echo ucfirst($order['status']); ?></p>
                    </div>
                </div>
                
                <div class="border-t pt-6 mb-6">
                    <h3 class="text-lg font-bold mb-3">Productos:</h3>
                    <div class="border-t pt-3">
                        <?php foreach ($order_items as $item): ?>
                        <div class="flex justify-between items-center mb-2">
                            <span><?php echo $item['product_name']; ?> x<?php echo $item['quantity']; ?></span>
                            <span>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                <h3 class="text-xl font-bold mb-6">¿Qué sigue?</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div class="text-center p-4 bg-blue-50 rounded-lg">
                        <div class="feature-icon mx-auto mb-3">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h4 class="font-semibold mb-2">Paso 1: Revisa tu WhatsApp</h4>
                        <p class="text-gray-600 text-sm">Hemos enviado las instrucciones de desbloqueo a tu numero registrado.</p>
                    </div>
                    
                    <div class="text-center p-4 bg-blue-50 rounded-lg">
                        <div class="feature-icon mx-auto mb-3">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h4 class="font-semibold mb-2">Paso 2: Sigue las Instrucciones</h4>
                        <p class="text-gray-600 text-sm">Sigue cada paso detalladamente para desbloquear tu dispositivo.</p>
                    </div>
                    
                    <div class="text-center p-4 bg-blue-50 rounded-lg">
                        <div class="feature-icon mx-auto mb-3">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h4 class="font-semibold mb-2">Paso 3: Soporte 24/7</h4>
                        <p class="text-gray-600 text-sm">Si tienes problemas, nuestro equipo te ayudará en todo momento.</p>
                    </div>
                </div>
                
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <div class="flex items-start">
                        <i class="fas fa-exclamation-circle text-yellow-500 mt-1 mr-3"></i>
                        <div>
                            <h4 class="font-semibold text-yellow-800">Importante</h4>
                            <p class="text-yellow-700 text-sm">Si no recibes el chat en los próximos 10 minutos contáctanos inmediatamente.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h3 class="text-xl font-bold mb-6">¿Necesitas ayuda?</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <a href="contact.php" class="bg-gray-100 text-gray-800 px-6 py-3 rounded-lg font-medium hover:bg-gray-200 transition duration-300 inline-block">
                        <i class="fas fa-envelope mr-2"></i> Contactar Soporte
                    </a>
                    
                    <a href="index.php" class="btn-primary text-white px-6 py-3 rounded-lg font-medium inline-block">
                        <i class="fas fa-home mr-2"></i> Volver al Inicio
                    </a>
                </div>
                
                <div class="mt-6 text-center">
                    <p class="text-gray-600">O escribe a soporte usando los numeros que aparecen al tocar el icono de WhatsApp</a></p>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once 'footer.php'; ?>