<?php
require_once 'config/database.php';

// Obtener slides desde la base de datos
$query = "SELECT * FROM carousel_slides WHERE is_active = TRUE ORDER BY display_order";
$stmt = $pdo->prepare($query);
$stmt->execute();
$slides = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Si no hay slides en la BD, usar los predeterminados
if (empty($slides)) {
    $slides = [
        [
            'title' => 'Servicios Profesionales',
            'subtitle' => 'Desbloquea tu dispositivo de forma rápida y segura',
            'image' => 'https://images.unsplash.com/photo-1516387938699-a93567ec168e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1500&q=80',
            'button_text' => 'Ver Servicios',
            'button_link' => '#products'
        ],
        [
            'title' => 'Seguridad Garantizada',
            'subtitle' => 'Soluciones 100% efectivas para proteger tu dispositivo',
            'image' => 'https://images.unsplash.com/photo-1598327105666-5b89351aff97?ixlib=rb-4.0.3&auto=format&fit=crop&w=1500&q=80',
            'button_text' => 'Ver Precios',
            'button_link' => '#products'
        ]
    ];
}
?>

<!-- Carrusel -->
<div class="relative w-full mt-2" id="carousel">
    <?php foreach ($slides as $index => $slide): ?>
    <!-- Imagen <?php echo $index + 1; ?> -->
    <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?> relative">
        <div class="bg-cover bg-center py-32" style="background-image: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('<?php echo $slide['image']; ?>')">
            <div class="container mx-auto px-6 text-center text-white">
                <h2 class="text-4xl font-bold mb-4"><?php echo $slide['title']; ?></h2>
                <h3 class="text-2xl mb-8"><?php echo $slide['subtitle']; ?></h3>
                <a href="<?php echo $slide['button_link']; ?>" class="btn-primary inline-block text-white font-bold rounded-full py-4 px-8 shadow-lg uppercase tracking-wider"><?php echo $slide['button_text']; ?></a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    
    <!-- Controles del carrusel -->
    <button class="absolute top-1/2 left-4 transform -translate-y-1/2 bg-white rounded-full p-3 shadow-md hover:bg-primary hover:text-white transition duration-300" id="prev-button">
        <i class="fas fa-chevron-left text-xl"></i>
    </button>
    <button class="absolute top-1/2 right-4 transform -translate-y-1/2 bg-white rounded-full p-3 shadow-md hover:bg-primary hover:text-white transition duration-300" id="next-button">
        <i class="fas fa-chevron-right text-xl"></i>
    </button>
    
    <!-- Indicadores -->
    <div class="absolute bottom-4 left-0 right-0 flex justify-center space-x-2">
        <?php for ($i = 0; $i < count($slides); $i++): ?>
        <button class="carousel-indicator w-3 h-3 rounded-full bg-white opacity-50 hover:opacity-100 transition duration-300" data-index="<?php echo $i; ?>"></button>
        <?php endfor; ?>
    </div>
</div>