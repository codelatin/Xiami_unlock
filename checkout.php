<?php
session_start();
require_once 'config/database.php';

// Si el carrito está vacío, redirigir al index
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: index.php');
    exit();
}

// Función para obtener el país del usuario por IP
function getUserCountryByIP() {
    // Usamos un servicio externo para obtener información de geolocalización por IP
    $ip = $_SERVER['REMOTE_ADDR'];
    
    // Para desarrollo local, usar una IP de prueba o un valor por defecto
    if ($ip == '127.0.0.1' || $ip == '::1') {
        // Puedes cambiar este valor para probar diferentes países
        return 'NI'; // Nicaragua por defecto para desarrollo
    }
    
    try {
        $url = "http://www.geoplugin.net/json.gp?ip=" . $ip;
        $response = file_get_contents($url);
        $data = json_decode($response, true);
        
        if ($data && isset($data['geoplugin_countryCode'])) {
            return $data['geoplugin_countryCode'];
        }
    } catch (Exception $e) {
        // En caso de error, usar un valor por defecto
        error_log("Error obteniendo país por IP: " . $e->getMessage());
    }
    
    return 'US'; // Valor por defecto si no se puede determinar
}

// Obtener métodos de pago disponibles para el país del usuario
$userCountry = getUserCountryByIP();

try {
    // Consultar métodos de pago activos para el país del usuario
    $stmt = $pdo->prepare("
        SELECT pm.*, pb.account_number, pb.account_holder, pb.account_type, pb.bank_name, pb.logo_url 
        FROM payment_methods pm 
        LEFT JOIN payment_banks pb ON pm.id = pb.payment_method_id 
        WHERE pm.is_active = TRUE 
        AND (pm.countries IS NULL OR FIND_IN_SET(?, pm.countries) > 0)
        ORDER BY pm.name
    ");
    $stmt->execute([$userCountry]);
    $availablePaymentMethods = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Si no hay métodos específicos para este país, obtener los globales (sin restricción de país)
    if (empty($availablePaymentMethods)) {
        $stmt = $pdo->prepare("
            SELECT pm.*, pb.account_number, pb.account_holder, pb.account_type, pb.bank_name, pb.logo_url 
            FROM payment_methods pm 
            LEFT JOIN payment_banks pb ON pm.id = pb.payment_method_id 
            WHERE pm.is_active = TRUE AND pm.countries IS NULL
            ORDER BY pm.name
        ");
        $stmt->execute();
        $availablePaymentMethods = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (Exception $e) {
    $error = "Error al cargar métodos de pago: " . $e->getMessage();
    $availablePaymentMethods = [];
}

// Procesar el formulario si se envió
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validar que el método de pago seleccionado esté disponible
    $payment_method = $_POST['payment_method'];
    $validPaymentMethod = false;
    
    foreach ($availablePaymentMethods as $method) {
        if ($method['code'] == $payment_method) {
            $validPaymentMethod = true;
            break;
        }
    }
    
    if (!$validPaymentMethod) {
        $error = "Método de pago no válido.";
    } else {
        // Recoger datos del formulario
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        
        // Calcular totales
        $subtotal = 0;
        foreach ($_SESSION['cart'] as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        $tax = $subtotal * 0.16; // 16% de IVA
        $total = $subtotal;
        
        try {
            // Guardar orden en la base de datos
            $stmt = $pdo->prepare("INSERT INTO orders (first_name, last_name, email, phone, payment_method, subtotal, tax, total_amount, status, user_country) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', ?)");
            $stmt->execute([$first_name, $last_name, $email, $phone, $payment_method, $subtotal, $tax, $total, $userCountry]);
            $order_id = $pdo->lastInsertId();
            
            // Guardar items de la orden
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_name, price, quantity) VALUES (?, ?, ?, ?, ?)");
            
            foreach ($_SESSION['cart'] as $item) {
                $stmt->execute([$order_id, $item['id'], $item['name'], $item['price'], $item['quantity']]);
            }
            
            // Redirigir a página de confirmación
            header("Location: confirmation.php?order_id=$order_id");
            exit();
            
        } catch (Exception $e) {
            $error = "Error al procesar la orden: " . $e->getMessage();
        }
    }
}

// Calcular totales para mostrar
$subtotal = 0;
foreach ($_SESSION['cart'] as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$tax = $subtotal * 0.16;
$total = $subtotal;

// Establecer el título de la página
$page_title = 'Checkout - XIAOMIUNLOCK';
?>

<?php require_once 'header.php'; ?>

<main class="pt-20">
    <!-- Breadcrumb -->
    <div class="bg-gray-100 py-4">
        <div class="container mx-auto px-4">
            <nav class="flex" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2">
                    <li>
                        <a href="index.php" class="text-gray-500 hover:text-primary">Inicio</a>
                    </li>
                    <li>
                        <span class="text-gray-400 mx-2">/</span>
                    </li>
                    <li>
                        <a href="#" class="text-gray-500 hover:text-primary">Carrito</a>
                    </li>
                    <li>
                        <span class="text-gray-400 mx-2">/</span>
                    </li>
                    <li class="text-primary" aria-current="page">
                        Checkout
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="container mx-auto px-4 py-12">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Finalizar Compra</h1>
        
        <?php if (isset($error)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            <?php echo $error; ?>
        </div>
        <?php endif; ?>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Formulario de compra -->
            <div>
                <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
                    <h2 class="text-xl font-bold mb-6">Información de Contacto</h2>
                    
                    <form id="checkout-form" method="POST">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="first_name" class="block text-sm font-medium text-gray-700 mb-1">Nombre *</label>
                                <input type="text" id="first_name" name="first_name" class="w-full px-4 py-2 border rounded-lg focus:ring-primary focus:border-primary" required placeholder="Ej: Jonas">
                            </div>
                            <div>
                                <label for="last_name" class="block text-sm font-medium text-gray-700 mb-1">Apellido *</label>
                                <input type="text" id="last_name" name="last_name" class="w-full px-4 py-2 border rounded-lg focus:ring-primary focus:border-primary" required placeholder="Ej: Pabel">
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                            <input type="email" id="email" name="email" class="w-full px-4 py-2 border rounded-lg focus:ring-primary focus:border-primary" required placeholder="Ej: xiaomi@outlock.com">
                        </div>
                        
                        <div class="mb-4">
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">WhatsApp *</label>
                            <input type="tel" id="phone" name="phone" class="w-full px-4 py-2 border rounded-lg focus:ring-primary focus:border-primary" required placeholder="Ej: +5212345678">
                        </div>
                        
                        <h2 class="text-xl font-bold my-6">Método de Pago</h2>
                        
                        <div class="mb-6">
                            <div class="grid grid-cols-1 gap-3" id="payment-methods-container">
                                <?php if (empty($availablePaymentMethods)): ?>
                                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                        <p class="text-yellow-700">No hay métodos de pago disponibles para tu país. Por favor, contáctanos.</p>
                                    </div>
                                <?php else: ?>
                                    <?php 
                                    $first = true;
                                    foreach ($availablePaymentMethods as $method): 
                                        $hasBankInfo = !empty($method['account_number']);
                                    ?>
                                    <div class="relative payment-method-option">
                                        <input class="sr-only" id="payment_<?php echo $method['code']; ?>" 
                                               type="radio" name="payment_method" 
                                               value="<?php echo $method['code']; ?>" 
                                               <?php echo $first ? 'checked' : ''; ?>
                                               data-has-bank-info="<?php echo $hasBankInfo ? 'true' : 'false'; ?>">
                                        <label class="flex cursor-pointer border border-gray-300 rounded-lg p-4 focus:outline-none hover:border-primary" 
                                               for="payment_<?php echo $method['code']; ?>">
                                            <div class="flex items-center w-full">
                                                <?php 
                                                // Mostrar logo del banco si existe, de lo contrario mostrar icono genérico
                                                if (!empty($method['logo_url'])) {
                                                    echo '<img src="' . $method['logo_url'] . '" class="h-8 mr-4" alt="' . $method['name'] . '">';
                                                } else {
                                                    $iconClass = 'fas fa-credit-card'; // Icono por defecto
                                                    
                                                    if (strpos(strtolower($method['name']), 'paypal') !== false) {
                                                        $iconClass = 'fab fa-paypal';
                                                    } elseif (strpos(strtolower($method['name']), 'transfer') !== false || 
                                                              strpos(strtolower($method['name']), 'banco') !== false) {
                                                        $iconClass = 'fas fa-university';
                                                    } elseif (strpos(strtolower($method['name']), 'cash') !== false) {
                                                        $iconClass = 'fas fa-money-bill-wave';
                                                    } elseif (strpos(strtolower($method['name']), 'binance') !== false) {
                                                        $iconClass = 'fab fa-bitcoin';
                                                    } elseif (strpos(strtolower($method['name']), 'nequi') !== false) {
                                                        $iconClass = 'fas fa-mobile-alt';
                                                    }
                                                    echo '<i class="' . $iconClass . ' text-2xl text-gray-600 mr-4"></i>';
                                                }
                                                ?>
                                                <span class="font-medium"><?php echo $method['name']; ?></span>
                                            </div>
                                        </label>
                                        
                                        <!-- Detalles de cuenta bancaria (se muestra solo si tiene información y está seleccionado) -->
                                        <?php if ($hasBankInfo): ?>
                                        <div class="bank-details mt-3 p-4 bg-gray-50 rounded-lg hidden" id="bank-details-<?php echo $method['code']; ?>">
                                            <h4 class="font-semibold mb-2">Información de la cuenta:</h4>
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                                <div>
                                                    <p class="text-sm"><span class="font-medium">Banco:</span> <?php echo $method['bank_name']; ?></p>
                                                    <p class="text-sm"><span class="font-medium">Titular:</span> <?php echo $method['account_holder']; ?></p>
                                                </div>
                                                <div>
                                                    <p class="text-sm"><span class="font-medium">Número de cuenta:</span> 
                                                        <span class="font-mono"><?php echo $method['account_number']; ?></span>
                                                        <button type="button" class="ml-2 text-blue-500 copy-btn" data-account="<?php echo $method['account_number']; ?>">
                                                            <i class="fas fa-copy"></i>
                                                        </button>
                                                    </p>
                                                    <?php if (!empty($method['account_type'])): ?>
                                                    <p class="text-sm"><span class="font-medium">Tipo de cuenta:</span> <?php echo $method['account_type']; ?></p>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <?php if (!empty($method['logo_url'])): ?>
                                            <div class="mt-3 flex justify-center">
                                                <img src="<?php echo $method['logo_url']; ?>" class="h-16" alt="<?php echo $method['bank_name']; ?>">
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php 
                                    $first = false;
                                    endforeach; 
                                endif; 
                                ?>
                            </div>
                        </div>
                        
                        <div class="flex items-center mb-6">
                            <input type="checkbox" id="terms" name="terms" class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded" required>
                            <label for="terms" class="ml-2 block text-sm text-gray-700">
                                Acepto los <a href="#" class="text-primary hover:underline">términos y condiciones</a> y la <a href="#" class="text-primary hover:underline">política de privacidad</a>
                            </label>
                        </div>
                        
                        <button type="submit" class="w-full btn-primary text-white py-3 rounded-lg font-semibold text-lg">
                            Confirmar Pedido
                        </button>
                    </form>
                </div>
                
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-xl font-bold mb-4">Información importante</h2>
                    <div class="space-y-3">
                        <div class="flex items-start">
                            <i class="fas fa-lock text-primary mt-1 mr-3"></i>
                            <p class="text-gray-600">Tus datos están protegidos y solo se utilizan para procesar tu pedido.</p>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-shield-alt text-primary mt-1 mr-3"></i>
                            <p class="text-gray-600">Garantía de reembolso de 30 días si nuestro servicio no funciona para tu dispositivo.</p>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-envelope text-primary mt-1 mr-3"></i>
                            <p class="text-gray-600">Recibirás las instrucciones de desbloqueo por WhatsApp inmediatamente después de confirmar el pago.</p>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-clock text-primary mt-1 mr-3"></i>
                            <p class="text-gray-600">Procesamiento inmediato. Tu servicio estará listo en menos de 24 horas.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Resumen del pedido -->
            <div>
                <div class="bg-white rounded-lg shadow-lg p-6 sticky top-24">
                    <h2 class="text-xl font-bold mb-6">Resumen del Pedido</h2>
                    
                    <div class="border-b pb-4 mb-4">
                        <?php foreach ($_SESSION['cart'] as $item): ?>
                        <div class="flex justify-between items-center mb-3">
                            <div>
                                <h3 class="font-semibold"><?php echo $item['name']; ?></h3>
                                <p class="text-gray-600 text-sm">Cantidad: <?php echo $item['quantity']; ?></p>
                            </div>
                            <span class="font-semibold">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="space-y-2 mb-4">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal</span>
                            <span>$<?php echo number_format($subtotal, 2); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">IVA (0%)</span>
                            <span>$0</span>
                        </div>
                    </div>
                    
                    <div class="border-t pt-4 mb-6">
                        <div class="flex justify-between text-lg font-bold">
                            <span>Total</span>
                            <span class="text-primary">$<?php echo number_format($total, 2); ?></span>
                        </div>
                    </div>
                    
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                        <div class="flex items-start">
                            <i class="fas fa-gift text-blue-500 mt-1 mr-3"></i>
                            <div>
                                <h3 class="font-semibold text-blue-800">¡Oferta especial!</h3>
                                <p class="text-blue-600 text-sm">Obtén un 0% de IVA en la compra actual</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-lock mr-2"></i>
                        <span>Transacción segura</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mostrar/ocultar detalles bancarios según el método seleccionado
    const paymentMethods = document.querySelectorAll('input[name="payment_method"]');
    const bankDetails = document.querySelectorAll('.bank-details');
    
    // Función para mostrar los detalles del método seleccionado
    function showSelectedPaymentDetails() {
        // Ocultar todos los detalles primero
        bankDetails.forEach(detail => {
            detail.classList.add('hidden');
        });
        
        // Mostrar detalles del método seleccionado
        const selectedMethod = document.querySelector('input[name="payment_method"]:checked');
        if (selectedMethod && selectedMethod.dataset.hasBankInfo === 'true') {
            const detailsId = 'bank-details-' + selectedMethod.value;
            const detailsElement = document.getElementById(detailsId);
            if (detailsElement) {
                detailsElement.classList.remove('hidden');
            }
        }
    }
    
    // Mostrar detalles al cargar la página
    showSelectedPaymentDetails();
    
    // Mostrar detalles cuando cambia la selección
    paymentMethods.forEach(method => {
        method.addEventListener('change', showSelectedPaymentDetails);
    });
    
    // Funcionalidad para copiar número de cuenta
    document.querySelectorAll('.copy-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const accountNumber = this.dataset.account;
            navigator.clipboard.writeText(accountNumber).then(() => {
                // Cambiar icono temporalmente para mostrar que se copió
                const icon = this.querySelector('i');
                const originalClass = icon.className;
                icon.className = 'fas fa-check text-green-500';
                
                setTimeout(() => {
                    icon.className = originalClass;
                }, 2000);
            });
        });
    });
});

document.getElementById('checkout-form').addEventListener('submit', function(e) {
    // Validación básica
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Procesando...';
    
    // El formulario se enviará normalmente mediante POST
});

// Validación de email
document.getElementById('email').addEventListener('blur', function() {
    const email = this.value;
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    
    if (!emailRegex.test(email)) {
        this.classList.add('border-red-500');
    } else {
        this.classList.remove('border-red-500');
    }
});

// Validación de teléfono
document.getElementById('phone').addEventListener('blur', function() {
    const phone = this.value.replace(/\D/g, '');
    
    if (phone.length < 8) {
        this.classList.add('border-red-500');
    } else {
        this.classList.remove('border-red-500');
    }
});
</script>

<?php require_once 'footer.php'; ?>