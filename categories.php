<?php
session_start();
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
?>
<?php
// Incluir configuración de base de datos y conexión
require_once 'config/database.php';

// Obtener el slug de la categoría desde la URL
$category_slug = isset($_GET['slug']) ? $_GET['slug'] : '';

// Verificar si se ha enviado una búsqueda
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';

// Configuración de paginación
$products_per_page = 12;
$current_page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($current_page - 1) * $products_per_page;

// Obtener información de la categoría actual
$query_category = "SELECT * FROM categories WHERE slug = :slug AND is_active = 1";
$stmt_category = $pdo->prepare($query_category);
$stmt_category->bindParam(':slug', $category_slug, PDO::PARAM_STR);
$stmt_category->execute();
$current_category = $stmt_category->fetch(PDO::FETCH_ASSOC);

// Si no se encuentra la categoría, redirigir o mostrar error
if (!$current_category) {
    header("Location: index.php");
    exit();
}

// Construir consulta base para productos
$query_base = "FROM products WHERE category_id = :category_id";
$params = [':category_id' => $current_category['id']];
$types = [':category_id' => PDO::PARAM_INT];

// Añadir filtro de búsqueda si existe
if (!empty($search_query)) {
    $query_base .= " AND (name LIKE :search OR description LIKE :search)";
    $params[':search'] = "%$search_query%";
    $types[':search'] = PDO::PARAM_STR;
}

// Obtener el total de productos para paginación
$query_count = "SELECT COUNT(*) as total " . $query_base;
$stmt_count = $pdo->prepare($query_count);
foreach ($params as $key => $value) {
    $stmt_count->bindValue($key, $value, $types[$key]);
}
$stmt_count->execute();
$total_products = $stmt_count->fetch(PDO::FETCH_ASSOC)['total'];
$total_pages = ceil($total_products / $products_per_page);

// Asegurarse de que la página actual no excede el total de páginas
if ($current_page > $total_pages && $total_pages > 0) {
    $current_page = $total_pages;
}

// Obtener productos de la categoría con paginación
$query_products = "SELECT * " . $query_base . " ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
$stmt_products = $pdo->prepare($query_products);

// Bind de parámetros
foreach ($params as $key => $value) {
    $stmt_products->bindValue($key, $value, $types[$key]);
}
$stmt_products->bindValue(':limit', $products_per_page, PDO::PARAM_INT);
$stmt_products->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt_products->execute();
$products = $stmt_products->fetchAll(PDO::FETCH_ASSOC);

// Obtener todas las categorías para el menú lateral (opcional)
$query_all_categories = "SELECT * FROM categories WHERE is_active = 1 ORDER BY name";
$stmt_all_categories = $pdo->prepare($query_all_categories);
$stmt_all_categories->execute();
$all_categories = $stmt_all_categories->fetchAll(PDO::FETCH_ASSOC);

// Construir URL base para paginación
$base_url = "categories.php?slug=" . urlencode($category_slug);
if (!empty($search_query)) {
    $base_url .= "&search=" . urlencode($search_query);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $current_category['name']; ?> - Nuestros Servicios</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3B82F6',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <?php include 'header.php'; ?>
    
    <!-- Sección de Categoría con Búsqueda -->
    <section class="container mx-auto px-4 py-8">
        <div class="flex flex-col md:flex-row gap-8">
            <!-- Sidebar de categorías (opcional) -->
            <aside class="w-full md:w-1/4 bg-white p-6 rounded-lg shadow">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Categorías</h3>
                <ul class="space-y-2">
                    <?php foreach ($all_categories as $cat): ?>
                    <li>
                        <a href="categories.php?slug=<?php echo $cat['slug']; ?>" 
                           class="block py-2 px-4 rounded <?php echo $cat['slug'] == $category_slug ? 'bg-primary text-white' : 'text-gray-700 hover:bg-gray-100'; ?>">
                            <?php echo $cat['name']; ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </aside>

            <!-- Contenido principal -->
            <div class="w-full md:w-3/4">
                <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
                    <h1 class="text-3xl font-bold text-gray-800 mb-2"><?php echo $current_category['name']; ?></h1>
                    <p class="text-gray-600 mb-6"><?php echo $current_category['description']; ?></p>
                    
                    <!-- Barra de búsqueda -->
                    <form method="GET" action="categories.php" class="mb-6">
                        <input type="hidden" name="slug" value="<?php echo $category_slug; ?>">
                        <div class="relative">
                            <input type="text" name="search" value="<?php echo htmlspecialchars($search_query); ?>" 
                                   placeholder="Buscar servicios en esta categoría..." 
                                   class="w-full px-4 py-3 pr-12 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary">
                            <button type="submit" class="absolute right-3 top-3 text-gray-400 hover:text-primary">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                    
                    <!-- Resultados de búsqueda o mensaje -->
                    <?php if (!empty($search_query)): ?>
                        <div class="mb-6">
                            <p class="text-gray-600">
                                <?php if ($total_products > 0): ?>
                                    Se encontraron <span class="font-bold"><?php echo $total_products; ?></span> resultados para "<span class="font-bold"><?php echo htmlspecialchars($search_query); ?></span>"
                                <?php else: ?>
                                    No se encontraron resultados para "<span class="font-bold"><?php echo htmlspecialchars($search_query); ?></span>"
                                <?php endif; ?>
                                <a href="categories.php?slug=<?php echo $category_slug; ?>" class="text-primary hover:underline ml-2">Ver todos</a>
                            </p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Lista de productos -->
                <?php if (!empty($products)): ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <?php foreach ($products as $product): ?>
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden product-card">
                        <div class="relative">
                            <a href="product.php?id=<?php echo $product['id']; ?>">
                                <img src="<?php echo $product['image_url']; ?>" alt="<?php echo $product['name']; ?>" class="w-full object-cover">
                            </a>
                            
                        </div>
                        <div class="p-6">
                            <div class="flex items-center mb-4">
                                <i class="fas <?php echo $product['category_id'] === '1' ? 'fa-mobile' : 'fa-unlock-alt'; ?> text-primary text-2xl mr-3"></i>
                                <h3 class="text-xl font-bold"><?php echo $product['name']; ?></h3>
                            </div>
                            <p class="text-gray-600 mb-4"><?= substr($product['description'], 0, 40) ?>...</p>
                            <div class="flex justify-between items-center">
                                <div>
                                    <span class="text-2xl font-bold text-primary">$<?php echo $product['price']; ?></span>
                                </div>
                                <div>
                                    <a href="product.php?id=<?php echo $product['id']; ?>" class="bg-gray-200 text-gray-800 px-3 py-2 rounded-lg hover:bg-gray-300 transition duration-300 mr-2">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <button class="bg-primary text-white px-4 py-2 rounded-lg add-to-cart" 
                                            data-id="<?php echo $product['id']; ?>" 
                                            data-name="<?php echo $product['name']; ?>" 
                                            data-price="<?php echo $product['price']; ?>">
                                        <i class="fas fa-cart-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Paginación -->
                <?php if ($total_pages > 1): ?>
                <div class="flex justify-center mt-12">
                    <nav class="flex items-center space-x-2">
                        <!-- Botón Anterior -->
                        <a href="<?php echo $base_url . '&page=' . ($current_page > 1 ? $current_page - 1 : 1); ?>" 
                           class="px-4 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 hover:text-gray-700 <?php echo $current_page == 1 ? 'opacity-50 cursor-not-allowed' : ''; ?>">
                            <i class="fas fa-chevron-left mr-1"></i> Anterior
                        </a>

                        <!-- Números de página -->
                        <?php 
                        // Mostrar páginas (máximo 5 alrededor de la actual)
                        $start_page = max(1, $current_page - 2);
                        $end_page = min($total_pages, $start_page + 4);
                        
                        // Ajustar si estamos cerca del final
                        if ($end_page - $start_page < 4) {
                            $start_page = max(1, $end_page - 4);
                        }
                        
                        for ($i = $start_page; $i <= $end_page; $i++): 
                        ?>
                            <a href="<?php echo $base_url . '&page=' . $i; ?>" 
                               class="px-4 py-2 text-sm font-medium border rounded-lg <?php echo $i == $current_page ? 'bg-primary text-white border-primary' : 'text-gray-500 bg-white border-gray-300 hover:bg-gray-100'; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>

                        <!-- Botón Siguiente -->
                        <a href="<?php echo $base_url . '&page=' . ($current_page < $total_pages ? $current_page + 1 : $total_pages); ?>" 
                           class="px-4 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 hover:text-gray-700 <?php echo $current_page == $total_pages ? 'opacity-50 cursor-not-allowed' : ''; ?>">
                            Siguiente <i class="fas fa-chevron-right ml-1"></i>
                        </a>
                    </nav>
                </div>
                <?php endif; ?>

                <?php else: ?>
                <div class="bg-white rounded-lg shadow-lg p-8 text-center">
                    <i class="fas fa-search fa-3x text-gray-300 mb-4"></i>
                    <p class="text-gray-500 text-xl mb-4">No hay servicios disponibles en esta categoría.</p>
                    <a href="index.php" class="text-primary hover:underline">Volver al inicio</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    
<!-- Carrito de Compras -->
<div id="cart-modal" class="fixed inset-0 w-full h-full z-50 hidden">
    <div class="relative w-full h-full">
        <div class="absolute inset-0 w-full h-full bg-gray-900 opacity-50" id="cart-overlay"></div>
        <div class="absolute right-0 top-0 h-full w-full md:w-96 bg-white shadow-xl overflow-y-auto">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Tu Carrito</h2>
                    <button id="close-cart" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                
                <div id="cart-items" class="mb-6">
                    <!-- Los elementos del carrito se agregarán aquí dinámicamente -->
                </div>
                
                <div class="border-t pt-4">
                    <div class="flex justify-between mb-2">
                        <span class="font-semibold">Subtotal:</span>
                        <span id="cart-subtotal">$0.00</span>
                    </div>
                    <div class="flex justify-between mb-4">
                        <span class="font-semibold">Total:</span>
                        <span class="font-bold text-primary text-xl" id="cart-total">$0.00</span>
                    </div>
                    
                    <form action="checkout.php" method="get" id="checkout-form">
                        <input type="hidden" name="cart_data" id="cart-data">
                        <button type="submit" class="w-full btn-primary text-white py-3 rounded-lg font-semibold" id="checkout-button">Proceder al Pago</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
// Funcionalidad del carrusel - SOLO PARA INDEX.PHP
// Verificamos si estamos en la página index (que tiene carrusel)
const carousel = document.getElementById('carousel');
if (carousel) {
    let currentSlide = 0;
    const slides = document.querySelectorAll('.carousel-item');
    const indicators = document.querySelectorAll('.carousel-indicator');
    const totalSlides = slides.length;

    function showSlide(index) {
        // Ocultar todas las diapositivas
        slides.forEach(slide => slide.classList.remove('active'));
        indicators.forEach(indicator => {
            indicator.classList.remove('bg-primary', 'opacity-100');
            indicator.classList.add('bg-white', 'opacity-50');
        });
        
        // Ajustar el índice si es necesario
        if (index >= totalSlides) currentSlide = 0;
        else if (index < 0) currentSlide = totalSlides - 1;
        else currentSlide = index;
        
        // Mostrar la diapositiva actual
        if (slides[currentSlide]) slides[currentSlide].classList.add('active');
        if (indicators[currentSlide]) {
            indicators[currentSlide].classList.remove('bg-white', 'opacity-50');
            indicators[currentSlide].classList.add('bg-primary', 'opacity-100');
        }
    }

    // Event listeners para los controles
    if (document.getElementById('next-button')) {
        document.getElementById('next-button').addEventListener('click', () => showSlide(currentSlide + 1));
    }
    if (document.getElementById('prev-button')) {
        document.getElementById('prev-button').addEventListener('click', () => showSlide(currentSlide - 1));
    }

    // Event listeners para los indicadores
    indicators.forEach((indicator, index) => {
        indicator.addEventListener('click', () => showSlide(index));
    });

    // Cambio automático de diapositivas
    setInterval(() => showSlide(currentSlide + 1), 5000);

    // Inicializar el carrusel
    showSlide(0);
}

// Funcionalidad del carrito (compatible con index.php)
const cartModal = document.getElementById('cart-modal');
const cartItems = document.getElementById('cart-items');
const cartCount = document.getElementById('cart-count');
const cartSubtotal = document.getElementById('cart-subtotal');
const cartTotal = document.getElementById('cart-total');

// Abrir carrito
if (document.getElementById('cart-button')) {
    document.getElementById('cart-button').addEventListener('click', function(e) {
        e.preventDefault();
        updateCartDisplay();
        if (cartModal) cartModal.classList.remove('hidden');
    });
}

// Cerrar carrito
if (document.getElementById('close-cart')) {
    document.getElementById('close-cart').addEventListener('click', function() {
        if (cartModal) cartModal.classList.add('hidden');
    });
}

if (document.getElementById('cart-overlay')) {
    document.getElementById('cart-overlay').addEventListener('click', function() {
        if (cartModal) cartModal.classList.add('hidden');
    });
}

// Agregar productos al carrito (usando el mismo sistema que index.php)
document.querySelectorAll('.add-to-cart').forEach(button => {
    button.addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        const name = this.getAttribute('data-name');
        const price = parseFloat(this.getAttribute('data-price'));
        const quantityInput = document.getElementById('quantity-input');
        const quantity = quantityInput ? parseInt(quantityInput.value) || 1 : 1;
        
        // Enviar datos al servidor mediante AJAX
        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'add_to_cart.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                try {
                    const response = JSON.parse(xhr.responseText);
                    if (response.success) {
                        updateCartCount(response.cartCount);
                        updateCartDisplay();
                        showNotification(`${name} agregado al carrito`);
                    }
                } catch (e) {
                    console.error('Error parsing JSON response:', e);
                }
            }
        };
        xhr.send(`product_id=${id}&product_name=${name}&product_price=${price}&quantity=${quantity}`);
    });
});

// Actualizar contador del carrito
function updateCartCount(count) {
    if (cartCount) {
        cartCount.textContent = count;
    }
}

// Actualizar visualización del carrito
function updateCartDisplay() {
    const xhr = new XMLHttpRequest();
    xhr.open('GET', 'get_cart.php', true);
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            try {
                const cartData = JSON.parse(xhr.responseText);
                renderCart(cartData);
            } catch (e) {
                console.error('Error parsing cart data:', e);
            }
        }
    };
    xhr.send();
}

// Renderizar carrito
function renderCart(cartData) {
    if (!cartItems) return;
    
    cartItems.innerHTML = '';
    let total = 0;
    
    if (cartData.items && cartData.items.length > 0) {
        cartData.items.forEach(item => {
            const itemTotal = item.price * item.quantity;
            total += itemTotal;
            
            const cartItem = document.createElement('div');
            cartItem.classList.add('cart-item', 'border-b', 'py-4');
            cartItem.innerHTML = `
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <h4 class="font-semibold">${item.name}</h4>
                        <p class="text-gray-600">$${item.price.toFixed(2)} c/u</p>
                    </div>
                    <div class="flex items-center">
                        <button class="decrease-item text-gray-500 hover:text-primary mr-2" data-id="${item.id}">
                            <i class="fas fa-minus-circle"></i>
                        </button>
                        <span class="mx-2 font-medium">${item.quantity}</span>
                        <button class="increase-item text-gray-500 hover:text-primary ml-2" data-id="${item.id}">
                            <i class="fas fa-plus-circle"></i>
                        </button>
                    </div>
                    <div class="text-right ml-4">
                        <p class="font-semibold">$${itemTotal.toFixed(2)}</p>
                        <button class="remove-item text-red-500 hover:text-red-700 text-sm mt-1" data-id="${item.id}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            `;
            
            cartItems.appendChild(cartItem);
        });
    } else {
        cartItems.innerHTML = '<p class="text-gray-500 text-center py-8">Tu carrito está vacío</p>';
    }
    
    // Actualizar totales
    if (cartSubtotal) cartSubtotal.textContent = `$${total.toFixed(2)}`;
    if (cartTotal) cartTotal.textContent = `$${total.toFixed(2)}`;
    
    // Agregar event listeners a los botones
    attachCartItemListeners();
}

// Adjuntar event listeners a los elementos del carrito
function attachCartItemListeners() {
    document.querySelectorAll('.increase-item').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            updateCartItemQuantity(id, 'increase');
        });
    });
    
    document.querySelectorAll('.decrease-item').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            updateCartItemQuantity(id, 'decrease');
        });
    });
    
    document.querySelectorAll('.remove-item').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            removeCartItem(id);
        });
    });
}

// Actualizar cantidad de un item en el carrito
function updateCartItemQuantity(productId, action) {
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'update_cart.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            try {
                const response = JSON.parse(xhr.responseText);
                if (response.success) {
                    updateCartCount(response.cartCount);
                    updateCartDisplay();
                }
            } catch (e) {
                console.error('Error parsing response:', e);
            }
        }
    };
    xhr.send(`product_id=${productId}&action=${action}`);
}

// Eliminar item del carrito
function removeCartItem(productId) {
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'remove_from_cart.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            try {
                const response = JSON.parse(xhr.responseText);
                if (response.success) {
                    updateCartCount(response.cartCount);
                    updateCartDisplay();
                }
            } catch (e) {
                console.error('Error parsing response:', e);
            }
        }
    };
    xhr.send(`product_id=${productId}`);
}

// Función para mostrar notificación
function showNotification(message) {
    // Crear elemento de notificación si no existe
    let notification = document.getElementById('cart-notification');
    
    if (!notification) {
        notification = document.createElement('div');
        notification.id = 'cart-notification';
        notification.className = 'fixed top-4 right-4 bg-primary text-white px-6 py-3 rounded-lg shadow-lg z-50 transform transition-transform duration-300 translate-x-full';
        document.body.appendChild(notification);
    }
    
    notification.textContent = message;
    notification.classList.remove('translate-x-full');
    
    // Eliminar la notificación después de 3 segundos
    setTimeout(() => {
        notification.classList.add('translate-x-full');
    }, 3000);
}

// Funcionalidad para incrementar/decrementar cantidad (solo en product.php)
if (document.getElementById('increase-quantity')) {
    document.getElementById('increase-quantity').addEventListener('click', function() {
        const input = document.getElementById('quantity-input');
        let value = parseInt(input.value);
        input.value = value + 1;
    });
}

if (document.getElementById('decrease-quantity')) {
    document.getElementById('decrease-quantity').addEventListener('click', function() {
        const input = document.getElementById('quantity-input');
        let value = parseInt(input.value);
        if (value > 1) {
            input.value = value - 1;
        }
    });
}

if (document.getElementById('quantity-input')) {
    document.getElementById('quantity-input').addEventListener('change', function() {
        let value = parseInt(this.value);
        if (isNaN(value) || value < 1) {
            this.value = 1;
        }
    });
}

// Funcionalidad de pestañas (solo en product.php)
if (document.querySelectorAll('[data-tab]').length > 0) {
    document.querySelectorAll('[data-tab]').forEach(tab => {
        tab.addEventListener('click', function() {
            // Remover clase activa de todas las pestañas
            document.querySelectorAll('[data-tab]').forEach(t => {
                t.classList.remove('border-primary', 'text-primary');
                t.classList.add('border-transparent', 'text-gray-600');
            });
            
            // Añadir clase activa a la pestaña clickeada
            this.classList.add('border-primary', 'text-primary');
            this.classList.remove('border-transparent', 'text-gray-600');
            
            // Ocultar todos los contenidos
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
                content.classList.add('hidden');
            });
            
            // Mostrar el contenido correspondiente
            const tabId = this.getAttribute('data-tab');
            const tabContent = document.getElementById(`tab-${tabId}`);
            if (tabContent) {
                tabContent.classList.remove('hidden');
                tabContent.classList.add('active');
            }
        });
    });
}

// Inicializar carrito al cargar la página
document.addEventListener('DOMContentLoaded', function() {
    // Actualizar contador del carrito
    const xhr = new XMLHttpRequest();
    xhr.open('GET', 'get_cart_count.php', true);
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            try {
                const response = JSON.parse(xhr.responseText);
                if (response.success) {
                    updateCartCount(response.cartCount);
                }
            } catch (e) {
                console.error('Error parsing cart count:', e);
            }
        }
    };
    xhr.send();
});
</script>
    <!-- Footer -->
    <?php include 'footer.php'; ?>

</body>
</html>