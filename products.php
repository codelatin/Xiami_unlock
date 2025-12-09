<?php
require_once 'config/database.php';

// Obtener productos desde la base de datos
$query = "SELECT * FROM products ORDER BY created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Servicios Populares -->
<section id="services" class="container mx-auto px-4 py-16">
    <h2 class="text-3xl font-bold text-center text-gray-800 mb-4">Servicios Populares</h2>
    <p class="text-gray-600 text-center max-w-2xl mx-auto mb-12">Ofrecemos los mejores servicios de desbloqueo de IMEI y FRP con garantía de satisfacción</p>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <?php 
        // Mostrar solo los primeros 3 productos como populares
        $popularProducts = array_slice($products, 0, 3);
        foreach ($popularProducts as $product): 
        ?>
        <div class="bg-white rounded-lg shadow-lg overflow-hidden product-card">
            <div class="relative">
                <!--img src="<?php echo $product['image_url']; ?>" alt="<?php echo $product['name']; ?>" class="w-full h-48 object-cover"-->
                <a href="product.php?id=<?php echo $product['id']; ?>" >
                    <img src="<?php echo $product['image_url']; ?>" alt="<?php echo $product['name']; ?>" class="w-full object-cover">
                </a>                <span class="absolute top-4 left-4 bg-primary text-white text-sm font-medium px-3 py-1 rounded-full">POPULAR</span>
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
                        <button class="btn-primary text-white px-4 py-2 rounded-lg add-to-cart" 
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
</section>

<!-- Todos los Productos -->
<section id="products" class="bg-white py-16">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-4">Nuestros Servicios</h2>
        <p class="text-gray-600 text-center max-w-2xl mx-auto mb-12">Tenemos solución para todos los modelos de dispositivos móviles</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php 
            $popularProducts = array_slice($products, 3, 12);
            foreach ($popularProducts as $product): 
            ?>
            <div class="bg-white rounded-lg shadow-lg overflow-hidden product-card">
                <!--img src="<?php echo $product['image_url']; ?>" alt="<?php echo $product['name']; ?>" class="w-full h-48 object-cover"-->
                <a href="product.php?id=<?php echo $product['id']; ?>" >
                    <img src="<?php echo $product['image_url']; ?>" alt="<?php echo $product['name']; ?>" class="w-full object-cover">
                </a>
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <i class="fas <?php 
                            if ($product['category_id'] === '1') echo 'fa-sim-card';
                            elseif ($product['category_id'] === '2') echo 'fa-unlock';
                            else echo 'fa-mobile-alt';
                        ?> text-primary text-2xl mr-3"></i>
                        <h3 class="text-xl font-bold"><?php echo $product['name']; ?></h3>
                    </div>
                    <p class="text-gray-600 mb-4"><?= substr($product['description'], 0, 40) ?>...</p>
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-bold text-primary">$<?php echo $product['price']; ?></span>
                        <div>
                            <a href="product.php?id=<?php echo $product['id']; ?>" class="bg-gray-200 text-gray-800 px-3 py-2 rounded-lg hover:bg-gray-300 transition duration-300 mr-2">
                                <i class="fas fa-eye"></i>
                            </a>
                            <button class="btn-primary text-white px-4 py-2 rounded-lg add-to-cart" 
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
        
        <div class="text-center mt-12">
            <a href="#" class="inline-block bg-gray-100 text-gray-800 px-6 py-3 rounded-lg font-medium hover:bg-gray-200 transition duration-300">Ver todos los servicios</a>
        </div>
    </div>
</section>