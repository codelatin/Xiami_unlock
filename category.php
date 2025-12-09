<?php
// Obtener categorías desde la base de datos
$query_categories = "SELECT * FROM categories WHERE is_active = 1 ORDER BY created_at DESC";
$stmt_categories = $pdo->prepare($query_categories);
$stmt_categories->execute();
$categories = $stmt_categories->fetchAll(PDO::FETCH_ASSOC);

// Para cada categoría, obtener 3 productos
foreach ($categories as &$category) {
    $query_products = "SELECT * FROM products WHERE category_id = :category_id  = 1 ORDER BY created_at DESC LIMIT 3";
    $stmt_products = $pdo->prepare($query_products);
    $stmt_products->bindParam(':category_id', $category['id'], PDO::PARAM_INT);
    $stmt_products->execute();
    $category['products'] = $stmt_products->fetchAll(PDO::FETCH_ASSOC);
}
unset($category); // Romper la referencia
?>

<!-- Sección de Categorías con Productos -->
<section id="categories" class="container mx-auto px-4 py-16 bg-gray-50">
    <h2 class="text-3xl font-bold text-center text-gray-800 mb-4">Nuestras Categorías</h2>
    <p class="text-gray-600 text-center max-w-2xl mx-auto mb-12">Explora nuestros servicios organizados por categorías</p>
    
    <?php foreach ($categories as $category): ?>
    <div class="mb-16">
        <div class="flex items-center justify-between mb-8">
            <h3 class="text-2xl font-bold text-gray-800"><?php echo $category['name']; ?></h3>
            <a href="categories.php?slug=<?php echo $category['slug']; ?>" class="text-primary hover:underline flex items-center">
                Ver todos <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        
        <?php if (!empty($category['products'])): ?>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php foreach ($category['products'] as $product): ?>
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
        <?php else: ?>
        <div class="bg-gray-100 rounded-lg p-8 text-center">
            <p class="text-gray-500">Próximamente habrá servicios en esta categoría.</p>
        </div>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
</section>