<?php
// product.php
//documentation: Página de detalle del producto
// Autor: piter
// Fecha: 2025-12-5
// Versión: 1.0

session_start();
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
require_once 'config/database.php';

// -------------------------------
//  OBTENER ID DEL PRODUCTO
// -------------------------------
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// -------------------------------
//  CONSULTA DEL PRODUCTO + IMAGEN PRINCIPAL
// -------------------------------
$query = "
    SELECT 
        p.*, 
        (
            SELECT image_url 
            FROM product_images 
            WHERE product_id = p.id 
            ORDER BY display_order ASC 
            LIMIT 1
        ) AS main_image
    FROM products p
    WHERE p.id = :id
    LIMIT 1
";

$stmt = $pdo->prepare($query);
$stmt->bindParam(':id', $product_id, PDO::PARAM_INT);
$stmt->execute();
$product = $stmt->fetch(PDO::FETCH_ASSOC);

// Validar si el producto existe
if (!$product) {
    header("Location: index.php");
    exit();
}

// -------------------------------
//  TODAS LAS IMÁGENES DEL PRODUCTO
// -------------------------------
$images_query = "
    SELECT image_url, alt_text
    FROM product_images
    WHERE product_id = :product_id
    ORDER BY display_order ASC
";

$images_stmt = $pdo->prepare($images_query);
$images_stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
$images_stmt->execute();
$product_images = $images_stmt->fetchAll(PDO::FETCH_ASSOC);

// -------------------------------
//  PRODUCTOS RELACIONADOS + IMAGEN PRINCIPAL
// -------------------------------
$related_query = "
    SELECT 
        p.*,
        (
            SELECT image_url 
            FROM product_images 
            WHERE product_id = p.id 
            ORDER BY display_order ASC 
            LIMIT 1
        ) AS main_image
    FROM products p
    WHERE p.category_id = :category_id
      AND p.id != :id
    LIMIT 3
";

$related_stmt = $pdo->prepare($related_query);
$related_stmt->bindParam(':category_id', $product['category_id'], PDO::PARAM_INT);
$related_stmt->bindParam(':id', $product_id, PDO::PARAM_INT);
$related_stmt->execute();
$related_products = $related_stmt->fetchAll(PDO::FETCH_ASSOC);

// Título de la página
$page_title = $product['name'] . " - XIAOMIUNLOCK";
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
                        <a href="index.php#products" class="text-gray-500 hover:text-primary">Servicios</a>
                    </li>
                    <li>
                        <span class="text-gray-400 mx-2">/</span>
                    </li>
                    <li class="text-primary truncate" aria-current="page">
                        <?php 
                        $name = $product['name'];
                        echo strlen($name) > 15 ? substr($name, 0, 15) . '...' : $name;
                        ?>

                    </li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Product Detail -->
    <section class="container mx-auto px-4 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Product Image -->
            <div>
                <!-- COLLAGE COMPLETO LISTO PARA PEGAR -->
<div class="grid grid-cols-4 gap-2">

    <!-- MINIATURAS IZQUIERDA -->
    <div class="col-span-1 flex flex-col gap-2">
        <?php foreach ($product_images as $img): ?>
            <img 
                src="<?= $img['image_url']; ?>" 
                alt="<?= $img['alt_text']; ?>"
                class="w-full h-20 object-cover rounded-lg border cursor-pointer hover:opacity-80 lightbox-img"
        onclick="openLightbox(this.src)"

            >
        <?php endforeach; ?>
    </div>

    <!-- COLLAGE PRINCIPAL -->
    <div class="col-span-3 grid grid-rows-3 gap-2">

        <!-- Imagen principal (reemplaza TU código anterior) -->
        <div class="row-span-2 rounded-lg overflow-hidden shadow-lg">
            <img 
                src="<?= $product['main_image']; ?>" 
                alt="<?= $product['name']; ?>" 
                class="w-full h-full object-cover"
            >
        </div>

        <!-- Dos imágenes secundarias abajo -->
        <div class="grid grid-cols-2 gap-2">

            

        </div>

    </div>

</div>

                
                <!-- Multimedia Section: YouTube Video and Additional Images -->
                <?php if (!empty($product['youtube_url']) || !empty($product['image2_url']) || !empty($product['image3_url']) || !empty($product['image4_url'])): ?>
                <div class="mt-8 bg-white rounded-lg shadow-lg p-6">
                    <h3 class="text-xl font-bold mb-4 text-gray-800">Multimedia</h3>
                    
                    <!-- YouTube Video -->
                    <?php if (!empty($product['youtube_url'])): ?>
                    <div class="mb-6">
                        <h4 class="text-lg font-semibold mb-3">Video Tutorial</h4>
                        <div class="aspect-w-16 aspect-h-9">
                            <?php
                            // Convertir URL de YouTube en embed
                            $youtube_url = $product['youtube_url'];
                            if (strpos($youtube_url, 'youtube.com') !== false) {
                                parse_str(parse_url($youtube_url, PHP_URL_QUERY), $params);
                                $video_id = isset($params['v']) ? $params['v'] : '';
                            } elseif (strpos($youtube_url, 'youtu.be') !== false) {
                                $video_id = substr(parse_url($youtube_url, PHP_URL_PATH), 1);
                            } else {
                                $video_id = $youtube_url; // Asumimos que es solo el ID
                            }
                            
                            if (!empty($video_id)): 
                            ?>
                            <iframe 
                                class="w-full h-64 rounded-lg" 
                                src="https://www.youtube.com/embed/<?php echo $video_id; ?>" 
                                title="YouTube video player" 
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen>
                            </iframe>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Additional Images -->
                    <?php 
                    $additional_images = [];
                    if (!empty($product['image2_url'])) $additional_images[] = $product['image2_url'];
                    if (!empty($product['image3_url'])) $additional_images[] = $product['image3_url'];
                    if (!empty($product['image4_url'])) $additional_images[] = $product['image4_url'];
                    
                    if (!empty($additional_images)): 
                    ?>
                    <div>
                        <h4 class="text-lg font-semibold mb-3">Imágenes Adicionales</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <?php foreach ($additional_images as $index => $image_url): ?>
                            <div class="rounded-lg overflow-hidden shadow-md">
                                <img src="<?php echo $image_url; ?>" alt="<?php echo $product['name']; ?> - Imagen <?php echo $index + 2; ?>" class="w-full h-40 object-cover cursor-pointer" onclick="openImageModal('<?php echo $image_url; ?>')">
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                
                <!-- Additional Info -->
                <div class="mt-8 bg-white rounded-lg shadow-lg p-6">
                    <h3 class="text-xl font-bold mb-4 text-gray-800">Información Adicional</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex items-center">
                            <i class="fas fa-mobile-alt text-primary mr-3"></i>
                            <span class="text-gray-600">Compatibilidad: Todos los modelos</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-shield-alt text-primary mr-3"></i>
                            <span class="text-gray-600">Garantía: 30 días</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-clock text-primary mr-3"></i>
                            <span class="text-gray-600">Tiempo: 1-24 horas</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-lock text-primary mr-3"></i>
                            <span class="text-gray-600">Seguro: 100% garantizado</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Product Info -->
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2"><?php echo $product['name']; ?></h1>
                <div class="flex items-center mb-4">
                    <div class="flex text-yellow-400 mr-2">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <span class="text-gray-600">(42 reseñas)</span>
                </div>
                
                <div class="mb-6">
                    <span class="text-3xl font-bold text-primary">$<?php echo $product['price']; ?></span>
                    <span class="text-lg text-gray-500 ml-2">IVA incluido</span>
                </div>
                
                <div class="prose max-w-none mb-8">
                    <?php 
                    // Permitir HTML en la descripción del producto
                    echo $product['description']; 
                    ?>
                    
                    <!-- Additional HTML content -->
                    <div class="mt-6">
                        <h3 class="text-xl font-bold mb-3">¿Qué incluye este servicio?</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li>Desbloqueo permanente de tu dispositivo</li>
                            <li>Soporte técnico durante el proceso</li>
                            <li>Garantía de 30 días</li>
                            <li>Instrucciones detalladas paso a paso</li>
                            <li>Asesoramiento post-servicio</li>
                        </ul>
                    </div>
                    
                    <div class="mt-6">
                        <h3 class="text-xl font-bold mb-3">Requisitos</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li>Dispositivo con acceso a Internet</li>
                            <li>Número de IMEI (marcar *#06# en tu teléfono)</li>
                            <li>Paciencia durante el proceso (puede tomar hasta 24 horas)</li>
                        </ul>
                    </div>
                </div>
                
                <div class="flex space-x-4 mb-8">
                    <div class="flex items-center border rounded-lg px-4 py-2">
                        <button class="text-gray-500 focus:outline-none focus:text-gray-600" id="decrease-quantity">
                            <i class="fas fa-minus"></i>
                        </button>
                        <input type="text" name="quantity" value="1" class="mx-2 text-center w-12 border-0 focus:ring-0" id="quantity-input">
                        <button class="text-gray-500 focus:outline-none focus:text-gray-600" id="increase-quantity">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    
                    <button class="btn-primary text-white px-8 py-3 rounded-lg font-semibold flex-1 add-to-cart" 
                            data-id="<?php echo $product['id']; ?>" 
                            data-name="<?php echo $product['name']; ?>" 
                            data-price="<?php echo $product['price']; ?>">
                        <i class="fas fa-shopping-cart mr-2"></i> Añadir al Carrito
                    </button>
                </div>
                
                <div class="border-t pt-6">
                    <div class="flex items-center mb-4">
                        <i class="fas fa-truck text-primary text-xl mr-3"></i>
                        <div>
                            <h4 class="font-semibold">Entrega Inmediata</h4>
                            <p class="text-gray-600">Recibe las instrucciones por WhatsApp en minutos</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center mb-4">
                        <i class="fas fa-shield-alt text-primary text-xl mr-3"></i>
                        <div>
                            <h4 class="font-semibold">Pago Seguro</h4>
                            <p class="text-gray-600">Transacciones protegidas con encriptación SSL</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center">
                        <i class="fas fa-headset text-primary text-xl mr-3"></i>
                        <div>
                            <h4 class="font-semibold">Soporte 24/7</h4>
                            <p class="text-gray-600">Nuestro equipo está disponible para ayudarte</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Product Tabs -->
    <section class="container mx-auto px-4 py-12">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="border-b">
                <nav class="flex -mb-px">
                    <button class="py-4 px-6 text-center border-b-2 border-primary text-primary font-medium" data-tab="description">
                        Descripción
                    </button>
                    <button class="py-4 px-6 text-center border-b-2 border-transparent text-gray-600 hover:text-primary font-medium" data-tab="specs">
                        Especificaciones
                    </button>
                    <button class="py-4 px-6 text-center border-b-2 border-transparent text-gray-600 hover:text-primary font-medium" data-tab="reviews">
                        Reseñas
                    </button>
                    
                </nav>
            </div>
            
            <div class="p-6">
                <div id="tab-description" class="tab-content active">
                    <div class="prose max-w-none">
                        <?php if (!empty($product['long_description'])): ?>
                        <?php echo $product['long_description']; ?>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div id="tab-specs" class="tab-content hidden">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="font-semibold mb-3">Información del Servicio</h4>
                            <table class="w-full">
                                <tr class="border-b">
                                    <td class="py-2 text-gray-600">Tipo de servicio</td>
                                    <td class="py-2 font-medium"><?php echo $product['category_id']; ?></td>
                                </tr>
                                <tr class="border-b">
                                    <td class="py-2 text-gray-600">Dispositivos compatibles</td>
                                    <td class="py-2 font-medium">Todos los modelos Samsung</td>
                                </tr>
                                <tr class="border-b">
                                    <td class="py-2 text-gray-600">Tiempo de entrega</td>
                                    <td class="py-2 font-medium">1-24 horas</td>
                                </tr>
                                <tr class="border-b">
                                    <td class="py-2 text-gray-600">Garantía</td>
                                    <td class="py-2 font-medium">30 días</td>
                                </tr>
                            </table>
                        </div>
                        
                        <div>
                            <h4 class="font-semibold mb-3">Requisitos Técnicos</h4>
                            <table class="w-full">
                                <tr class="border-b">
                                    <td class="py-2 text-gray-600">Conexión a Internet</td>
                                    <td class="py-2 font-medium">Requerida</td>
                                </tr>
                                <tr class="border-b">
                                    <td class="py-2 text-gray-600">Número de IMEI</td>
                                    <td class="py-2 font-medium">Necesario</td>
                                </tr>
                                <tr class="border-b">
                                    <td class="py-2 text-gray-600">Software especial</td>
                                    <td class="py-2 font-medium">No necesario</td>
                                </tr>
                                <tr class="border-b">
                                    <td class="py-2 text-gray-600">Conocimientos técnicos</td>
                                    <td class="py-2 font-medium">No necesarios</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                
                <div id="tab-reviews" class="tab-content hidden">
                    <div class="flex items-start mb-8">
                        <div class="text-center mr-8">
                            <div class="text-5xl font-bold text-primary mb-2">4.8</div>
                            <div class="flex justify-center text-yellow-400 mb-2">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                            <div class="text-gray-600">42 reseñas</div>
                        </div>
                        
                        <div class="flex-1">
                            <div class="flex items-center mb-1">
                                <span class="text-sm text-gray-600 w-16">5 estrellas</span>
                                <div class="h-2 bg-gray-200 rounded-full flex-1 mx-2">
                                    <div class="h-2 bg-yellow-400 rounded-full" style="width: 85%"></div>
                                </div>
                                <span class="text-sm text-gray-600 w-8">36</span>
                            </div>
                            <div class="flex items-center mb-1">
                                <span class="text-sm text-gray-600 w-16">4 estrellas</span>
                                <div class="h-2 bg-gray-200 rounded-full flex-1 mx-2">
                                    <div class="h-2 bg-yellow-400 rounded-full" style="width: 10%"></div>
                                </div>
                                <span class="text-sm text-gray-600 w-8">4</span>
                            </div>
                            <div class="flex items-center mb-1">
                                <span class="text-sm text-gray-600 w-16">3 estrellas</span>
                                <div class="h-2 bg-gray-200 rounded-full flex-1 mx-2">
                                    <div class="h-2 bg-yellow-400 rounded-full" style="width: 5%"></div>
                                </div>
                                <span class="text-sm text-gray-600 w-8">2</span>
                            </div>
                            <div class="flex items-center mb-1">
                                <span class="text-sm text-gray-600 w-16">2 estrellas</span>
                                <div class="h-2 bg-gray-200 rounded-full flex-1 mx-2">
                                    <div class="h-2 bg-yellow-400 rounded-full" style="width: 0%"></div>
                                </div>
                                <span class="text-sm text-gray-600 w-8">0</span>
                            </div>
                            <div class="flex items-center">
                                <span class="text-sm text-gray-600 w-16">1 estrella</span>
                                <div class="h-2 bg-gray-200 rounded-full flex-1 mx-2">
                                    <div class="h-2 bg-yellow-400 rounded-full" style="width: 0%"></div>
                                </div>
                                <span class="text-sm text-gray-600 w-8">0</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="space-y-6">
                        <div class="border-b pb-6">
                            <div class="flex items-center mb-2">
                                <div class="flex text-yellow-400 mr-2">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <span class="text-gray-600">Juan Pérez</span>
                                <span class="text-gray-400 mx-2">•</span>
                                <span class="text-gray-400">Hace 2 días</span>
                            </div>
                            <h4 class="font-semibold mb-2">¡Funcionó perfectamente!</h4>
                            <p class="text-gray-600">Mi Samsung Galaxy A01 estaba bloqueado y en menos de 2 horas ya estaba funcionando con cualquier compañía. El soporte fue excelente.</p>
                        </div>
                        
                        <div class="border-b pb-6">
                            <div class="flex items-center mb-2">
                                <div class="flex text-yellow-400 mr-2">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <span class="text-gray-600">María García</span>
                                <span class="text-gray-400 mx-2">•</span>
                                <span class="text-gray-400">Hace 1 semana</span>
                            </div>
                            <h4 class="font-semibold mb-2">Muy recomendable</h4>
                            <p class="text-gray-600">Tenía dudas al principio pero el proceso fue muy sencillo. Seguí las instrucciones y en menos de una hora mi teléfono estaba desbloqueado. Volveré a usar sus servicios.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Related Products -->
    <?php if (!empty($related_products)): ?>
    <section class="container mx-auto px-4 py-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-8">Servicios Relacionados</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php foreach ($related_products as $related_product): ?>
            <div class="bg-white rounded-lg shadow-lg overflow-hidden product-card">
                <img src="<?php echo $related_product['image_url']; ?>" alt="<?php echo $related_product['name']; ?>" class="w-full h-48 object-cover">
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <i class="fas <?php echo $related_product['category_id'] === 'IMEI' ? 'fa-mobile' : 'fa-unlock-alt'; ?> text-primary text-2xl mr-3"></i>
                        <h3 class="text-xl font-bold"><?php echo $related_product['name']; ?></h3>
                    </div>
                    <p class="text-gray-600 mb-4"><?php echo substr($related_product['description'], 0, 80); ?>...</p>
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-bold text-primary">$<?php echo $related_product['price']; ?></span>
                        <div>
                            <a href="product.php?id=<?php echo $related_product['id']; ?>" class="bg-gray-200 text-gray-800 px-3 py-2 rounded-lg hover:bg-gray-300 transition duration-300 mr-2">
                                <i class="fas fa-eye"></i>
                            </a>
                            <button class="btn-primary text-white px-4 py-2 rounded-lg add-to-cart" 
                                    data-id="<?php echo $related_product['id']; ?>" 
                                    data-name="<?php echo $related_product['name']; ?>" 
                                    data-price="<?php echo $related_product['price']; ?>">
                                <i class="fas fa-cart-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>
</main>

<!-- Image Modal -->
<div id="image-modal" class="fixed inset-0 z-50 hidden bg-black bg-opacity-75 flex items-center justify-center">
    <div class="relative max-w-4xl w-full mx-4">
        <button id="close-modal" class="absolute -top-10 right-0 text-white text-2xl z-10">
            <i class="fas fa-times"></i>
        </button>
        <img id="modal-image" src="" alt="" class="w-full h-auto rounded-lg">
    </div>
</div>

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

// Funciones para el modal de imágenes
function openImageModal(imageUrl) {
    const modal = document.getElementById('image-modal');
    const modalImage = document.getElementById('modal-image');
    
    if (modal && modalImage) {
        modalImage.src = imageUrl;
        modal.classList.remove('hidden');
    }
}

function closeImageModal() {
    const modal = document.getElementById('image-modal');
    if (modal) {
        modal.classList.add('hidden');
    }
}

// Event listener para cerrar el modal
if (document.getElementById('close-modal')) {
    document.getElementById('close-modal').addEventListener('click', closeImageModal);
}

if (document.getElementById('image-modal')) {
    document.getElementById('image-modal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeImageModal();
        }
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








<!-- Lightbox -->
<div id="lightbox" class="lightbox" onclick="closeLightbox()">
    <img id="lightbox-img" class="lightbox-content">
</div>

<style>
.lightbox {
    display: none;
    position: fixed;
    z-index: 9999;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.8);
    justify-content: center;
    align-items: center;
}

.lightbox-content {
    max-width: 90%;
    max-height: 90%;
    border-radius: 10px;
    box-shadow: 0 0 20px #000;
    transition: 0.3s;
    animation: zoomIn 0.25s ease;
}

@keyframes zoomIn {
    from { transform: scale(0.7); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}
</style>

<script>
function openLightbox(src) {
    document.getElementById('lightbox-img').src = src;
    document.getElementById('lightbox').style.display = 'flex';
}

function closeLightbox() {
    document.getElementById('lightbox').style.display = 'none';
}
</script>





<?php require_once 'footer.php'; ?>