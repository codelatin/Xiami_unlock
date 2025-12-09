<?php
session_start();
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre Nosotros - Nuestra Empresa</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3B82F6',
                        youtube: '#FF0000',
                        telegram: '#0088CC',
                        whatsapp: '#25D366',
                        facebook: '#1877F2',
                        twitter: '#1DA1F2'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <?php include 'header.php'; ?>
    
    <!-- Sección Principal -->
    <section class="container mx-auto px-4 py-16">
        <div class="text-center mb-16">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-6">Sobre Nosotros</h1>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">Conoce más sobre nuestra empresa, misión, visión y conecta con nosotros a través de nuestras redes sociales.</p>
        </div>

        <div class="flex flex-col lg:flex-row gap-12 mb-20">
            <!-- Información de la empresa -->
            <div class="w-full lg:w-2/3">
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <h2 class="text-3xl font-bold text-gray-800 mb-6">Nuestra Historia</h2>
                    <div class="prose max-w-none text-gray-700">
                        <p class="mb-6">Somos una empresa comprometida con ofrecer los mejores servicios y productos a nuestros clientes. Desde nuestros inicios, nos hemos dedicado a innovar y mejorar constantemente para satisfacer las necesidades del mercado.</p>
                        
                        <h3 class="text-2xl font-semibold text-gray-800 mt-8 mb-4">Misión</h3>
                        <p class="mb-6">Proporcionar soluciones excepcionales que superen las expectativas de nuestros clientes, mediante servicios de alta calidad y un equipo comprometido con la excelencia.</p>
                        
                        <h3 class="text-2xl font-semibold text-gray-800 mt-8 mb-4">Visión</h3>
                        <p class="mb-6">Ser reconocidos como líderes en nuestro sector, manteniendo siempre nuestros valores de integridad, innovación y servicio al cliente.</p>
                        
                        <h3 class="text-2xl font-semibold text-gray-800 mt-8 mb-4">Valores</h3>
                        <ul class="list-disc list-inside mb-6 space-y-2">
                            <li><span class="font-semibold">Calidad:</span> Nos esforzamos por la excelencia en todo lo que hacemos.</li>
                            <li><span class="font-semibold">Innovación:</span> Buscamos constantemente nuevas y mejores formas de servir.</li>
                            <li><span class="font-semibold">Integridad:</span> Actuamos con honestidad y transparencia.</li>
                            <li><span class="font-semibold">Servicio al cliente:</span> Nuestros clientes son nuestra prioridad.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Tarjeta de redes sociales -->
            <div class="w-full lg:w-1/3">
                <div class="bg-white rounded-lg shadow-lg p-8 sticky top-8">
                    <h3 class="text-2xl font-bold text-gray-800 mb-6 text-center">Síguenos en</h3>
                    
                    <div class="space-y-4">
                        <!-- YouTube -->
                        <a href="https://youtube.com/tucanal" target="_blank" 
                           class="flex items-center p-4 rounded-lg bg-red-50 border border-red-100 hover:bg-red-100 transition duration-300 group">
                            <div class="w-12 h-12 rounded-full bg-youtube flex items-center justify-center mr-4 group-hover:scale-110 transition duration-300">
                                <i class="fab fa-youtube text-white text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-800">YouTube</h4>
                                <p class="text-sm text-gray-600">@TuCanal</p>
                            </div>
                            <i class="fas fa-external-link-alt ml-auto text-gray-400 group-hover:text-youtube"></i>
                        </a>

                        <!-- Telegram -->
                        <a href="https://t.me/tucanal" target="_blank" 
                           class="flex items-center p-4 rounded-lg bg-blue-50 border border-blue-100 hover:bg-blue-100 transition duration-300 group">
                            <div class="w-12 h-12 rounded-full bg-telegram flex items-center justify-center mr-4 group-hover:scale-110 transition duration-300">
                                <i class="fab fa-telegram text-white text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-800">Telegram</h4>
                                <p class="text-sm text-gray-600">@TuCanal</p>
                            </div>
                            <i class="fas fa-external-link-alt ml-auto text-gray-400 group-hover:text-telegram"></i>
                        </a>

                        <!-- WhatsApp -->
                        <a href="https://wa.me/tunumerowhatsapp" target="_blank" 
                           class="flex items-center p-4 rounded-lg bg-green-50 border border-green-100 hover:bg-green-100 transition duration-300 group">
                            <div class="w-12 h-12 rounded-full bg-whatsapp flex items-center justify-center mr-4 group-hover:scale-110 transition duration-300">
                                <i class="fab fa-whatsapp text-white text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-800">WhatsApp</h4>
                                <p class="text-sm text-gray-600">+1 234 567 8900</p>
                            </div>
                            <i class="fas fa-external-link-alt ml-auto text-gray-400 group-hover:text-whatsapp"></i>
                        </a>

                        <!-- Facebook -->
                        <a href="https://facebook.com/tupagina" target="_blank" 
                           class="flex items-center p-4 rounded-lg bg-blue-50 border border-blue-100 hover:bg-blue-100 transition duration-300 group">
                            <div class="w-12 h-12 rounded-full bg-facebook flex items-center justify-center mr-4 group-hover:scale-110 transition duration-300">
                                <i class="fab fa-facebook-f text-white text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-800">Facebook</h4>
                                <p class="text-sm text-gray-600">/TuPagina</p>
                            </div>
                            <i class="fas fa-external-link-alt ml-auto text-gray-400 group-hover:text-facebook"></i>
                        </a>

                        <!-- Twitter/X -->
                        <a href="https://twitter.com/tucuenta" target="_blank" 
                           class="flex items-center p-4 rounded-lg bg-blue-50 border border-blue-100 hover:bg-blue-100 transition duration-300 group">
                            <div class="w-12 h-12 rounded-full bg-twitter flex items-center justify-center mr-4 group-hover:scale-110 transition duration-300">
                                <i class="fab fa-x-twitter text-white text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-800">Twitter/X</h4>
                                <p class="text-sm text-gray-600">@TuCuenta</p>
                            </div>
                            <i class="fas fa-external-link-alt ml-auto text-gray-400 group-hover:text-twitter"></i>
                        </a>
                    </div>

                    <div class="mt-8 p-4 bg-gray-50 rounded-lg">
                        <h4 class="font-semibold text-gray-800 mb-2">Información de Contacto</h4>
                        <p class="text-gray-600 mb-1"><i class="fas fa-envelope mr-2 text-primary"></i> email@empresa.com</p>
                        <p class="text-gray-600 mb-1"><i class="fas fa-phone mr-2 text-primary"></i> +1 234 567 8900</p>
                        <p class="text-gray-600"><i class="fas fa-map-marker-alt mr-2 text-primary"></i> Ciudad, País</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Equipo -->
        <div class="mb-20">
            <h2 class="text-3xl font-bold text-gray-800 text-center mb-12">Nuestro Equipo</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Miembro 1 -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden text-center">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&h=400&q=80" 
                         alt="Miembro del equipo" class="w-full h-64 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800">Juan Pérez</h3>
                        <p class="text-primary font-medium mb-4">CEO & Fundador</p>
                        <div class="flex justify-center space-x-4">
                            <a href="#" class="text-gray-400 hover:text-primary"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#" class="text-gray-400 hover:text-primary"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="text-gray-400 hover:text-primary"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Miembro 2 -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden text-center">
                    <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&h=400&q=80" 
                         alt="Miembro del equipo" class="w-full h-64 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800">María García</h3>
                        <p class="text-primary font-medium mb-4">Directora de Marketing</p>
                        <div class="flex justify-center space-x-4">
                            <a href="#" class="text-gray-400 hover:text-primary"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#" class="text-gray-400 hover:text-primary"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="text-gray-400 hover:text-primary"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Miembro 3 -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden text-center">
                    <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&h=400&q=80" 
                         alt="Miembro del equipo" class="w-full h-64 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800">Carlos López</h3>
                        <p class="text-primary font-medium mb-4">Desarrollador Senior</p>
                        <div class="flex justify-center space-x-4">
                            <a href="#" class="text-gray-400 hover:text-primary"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#" class="text-gray-400 hover:text-primary"><i class="fab fa-github"></i></a>
                            <a href="#" class="text-gray-400 hover:text-primary"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Miembro 4 -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden text-center">
                    <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&h=400&q=80" 
                         alt="Miembro del equipo" class="w-full h-64 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800">Ana Rodríguez</h3>
                        <p class="text-primary font-medium mb-4">Diseñadora UX/UI</p>
                        <div class="flex justify-center space-x-4">
                            <a href="#" class="text-gray-400 hover:text-primary"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#" class="text-gray-400 hover:text-primary"><i class="fab fa-behance"></i></a>
                            <a href="#" class="text-gray-400 hover:text-primary"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Estadísticas -->
        <div class="bg-primary rounded-2xl shadow-lg p-12 text-white text-center mb-20">
            <h2 class="text-3xl font-bold mb-12">Números que Hablan por Nosotros</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="text-5xl font-bold mb-2">500+</div>
                    <p class="text-xl">Clientes Satisfechos</p>
                </div>
                <div>
                    <div class="text-5xl font-bold mb-2">1000+</div>
                    <p class="text-xl">Proyectos Completados</p>
                </div>
                <div>
                    <div class="text-5xl font-bold mb-2">5+</div>
                    <p class="text-xl">Años de Experiencia</p>
                </div>
                <div>
                    <div class="text-5xl font-bold mb-2">24/7</div>
                    <p class="text-xl">Soporte Disponible</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'footer.php'; ?>

    <!-- Script para funcionalidades comunes -->
    <script>
    // Funcionalidad del carrito (compatible con el sistema existente)
    document.addEventListener('DOMContentLoaded', function() {
        // Actualizar contador del carrito
        const xhr = new XMLHttpRequest();
        xhr.open('GET', 'get_cart_count.php', true);
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                try {
                    const response = JSON.parse(xhr.responseText);
                    if (response.success && document.getElementById('cart-count')) {
                        document.getElementById('cart-count').textContent = response.cartCount;
                    }
                } catch (e) {
                    console.error('Error parsing cart count:', e);
                }
            }
        };
        xhr.send();
    });
    </script>
</body>
</html>