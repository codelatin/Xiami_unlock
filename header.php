<?php
// Establecer el título de la página si no está definido
if (!isset($page_title)) {
    $page_title = 'XIAOMIUNLOCK - Servicios Profesionales de Desbloqueo IMEI y FRP';
}

// Establecer la descripción por defecto si no está definida
if (!isset($meta_description)) {
    $meta_description = 'Desbloqueo profesional de IMEI y eliminación de FRP para todos los modelos de celulares. Servicio 100% garantizado con soporte 24/7. ¡Libera tu dispositivo ahora!';
}

// Establecer palabras clave por defecto si no están definidas
if (!isset($meta_keywords)) {
    $meta_keywords = 'desbloqueo imei, eliminar frp, liberar celular, desbloqueo samsung, imei gratis, frp remove, unlock phone, servicio imei';
}

// Establecer la URL canónica si no está definida
$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http");
$host = $_SERVER['HTTP_HOST'];
$uri = $_SERVER['REQUEST_URI'];
if (!isset($canonical_url)) {
    $canonical_url = $protocol . "://" . $host . $uri;
}

// Establecer la imagen OG por defecto si no está definida
if (!isset($og_image)) {
    $og_image = $protocol . '://' . $host . '/assets/images/og-default.jpg';
}

// Establecer el tipo de contenido OG si no está definido
if (!isset($og_type)) {
    $og_type = 'website';
}
?>
<!DOCTYPE html>
<html lang="es" prefix="og: https://ogp.me/ns#">
<head>
    <!-- Meta Charset -->
    <meta charset="UTF-8">
    
    <!-- Viewport para responsive design -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Título de la página -->
    <title><?php echo htmlspecialchars($page_title); ?></title>
    
    <!-- Meta Description -->
    <meta name="description" content="<?php echo htmlspecialchars($meta_description); ?>">
    
    <!-- Meta Keywords -->
    <meta name="keywords" content="<?php echo htmlspecialchars($meta_keywords); ?>">
    
    <!-- Author -->
    <meta name="author" content="XIAOMIUNLOCK">
    
    <!-- Canonical URL para evitar contenido duplicado -->
    <link rel="canonical" href="<?php echo htmlspecialchars($canonical_url); ?>">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="<?php echo $og_type; ?>">
    <meta property="og:url" content="<?php echo htmlspecialchars($canonical_url); ?>">
    <meta property="og:title" content="<?php echo htmlspecialchars($page_title); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($meta_description); ?>">
    <meta property="og:image" content="<?php echo $og_image; ?>">
    <meta property="og:site_name" content="XIAOMIUNLOCK">
    <meta property="og:locale" content="es_ES">
    
    <!-- Twitter Card -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="<?php echo htmlspecialchars($canonical_url); ?>">
    <meta property="twitter:title" content="<?php echo htmlspecialchars($page_title); ?>">
    <meta property="twitter:description" content="<?php echo htmlspecialchars($meta_description); ?>">
    <meta property="twitter:image" content="<?php echo $og_image; ?>">
    <meta property="twitter:creator" content="@xiaomiunlock">
    
    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="/assets/images/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/assets/images/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/assets/images/favicon/favicon-16x16.png">
    <link rel="manifest" href="/assets/images/favicon/site.webmanifest">
    <link rel="mask-icon" href="/assets/images/favicon/safari-pinned-tab.svg" color="#ff6700">
    <meta name="msapplication-TileColor" content="#ff6700">
    <meta name="theme-color" content="#ff6700">
    
    <!-- Schema.org markup for Google -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Service",
      "name": "XIAOMIUNLOCK",
      "description": "<?php echo htmlspecialchars($meta_description); ?>",
      "serviceType": "Desbloqueo de dispositivos móviles",
      "provider": {
        "@type": "Organization",
        "name": "XIAOMIUNLOCK"
      },
      "areaServed": "Nicaragua, Costa Rica, Panamá",
      "availableChannel": {
        "@type": "ServiceChannel",
        "serviceUrl": "<?php echo htmlspecialchars($canonical_url); ?>"
      }
    }
    </script>
    
    <!-- Preload de recursos críticos -->
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="./assets/css/styleicon.css">
    <script src="./assets/js/tailwind.js"></script>
    <link rel="stylesheet" href="./assets/css/all.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#ff6700',
                        secondary: '#333333',
                        accent: '#2b90d9',
                        background: '#f5f5f5'
                    },
                    fontFamily: {
                        'sans': ['Poppins', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f5f5;
        }
        
        .hero-bg {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1516387938699-a93567ec168e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1500&q=80');
            background-size: cover;
            background-position: center;
        }
        
        .product-card {
            transition: all 0.3s ease;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
        
        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.15);
        }
        
        .cart-item {
            animation: fadeIn 0.5s ease;
        }
        
        .carousel-item {
            display: none;
            transition: opacity 0.8s ease;
        }
        
        .carousel-item.active {
            display: block;
        }
        
        .offer-banner {
            background: linear-gradient(135deg, #ff6700 0%, #ff9d00 100%);
            color: white;
        }
        
        .btn-primary {
            background-color: #ff6700;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background-color: #e65c00;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(230, 92, 0, 0.3);
        }
        
        .navbar {
            backdrop-filter: blur(10px);
            background-color: rgba(255, 255, 255, 0.95);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .feature-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(255, 103, 0, 0.1);
            color: #ff6700;
            font-size: 24px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body class="bg-background">

    <?php
// Incluir funciones del menú
require_once 'includes/menu_functions.php';
?>

<!-- Header -->
<header class="navbar fixed top-0 w-full z-50">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center py-4">
            <div class="flex items-center">
                <a href="index.php" class="flex items-center">
                    <i class="fas fa-mobile-alt text-primary text-2xl mr-2"></i>
                    <span class="font-semibold text-gray-800 text-xl">XIAOMIUNLOCK</span>
                </a>
            </div>
            
            <!-- Menú de navegación dinámico -->
            <?php echo renderNavigationMenu(); ?>
            
            <div class="flex items-center space-x-4">
                <a href="admin/login.php" class="hidden md:block bg-gray-100 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-200 transition duration-300">Iniciar Sesión</a>
                <a href="admin/register.php" class="hidden md:block btn-primary px-4 py-2 rounded-lg text-white">Registrarse</a>
                <a href="#" class="text-gray-600 hover:text-primary relative" id="cart-button">
                    <i class="fas fa-shopping-cart text-xl"></i>
                    <span class="absolute -right-2 -top-2 rounded-full bg-primary w-5 h-5 text-white text-xs flex items-center justify-center" id="cart-count"><?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?></span>
                </a>
                
                <button class="md:hidden text-gray-600" id="mobile-menu-button">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>
    </div>
</header>

<!-- Menú móvil -->
<div id="mobile-menu" class="fixed inset-0 bg-white z-40 hidden md:hidden">
    <div class="container mx-auto px-4 py-8">
        <button id="close-mobile-menu" class="absolute top-4 right-4 text-gray-600">
            <i class="fas fa-times text-2xl"></i>
        </button>
        
        <nav class="space-y-4 mt-8">
            <?php
            $menu = getNavigationMenu();
            foreach ($menu['main'] as $item): 
            ?>
            <div>
                <a href="<?php echo htmlspecialchars($item['url']); ?>" class="block py-2 text-lg font-medium text-gray-800 hover:text-primary">
                    <?php if ($item['icon']): ?>
                    <i class="<?php echo htmlspecialchars($item['icon']); ?> mr-2"></i>
                    <?php endif; ?>
                    <?php echo htmlspecialchars($item['title']); ?>
                </a>
                
                <?php if (isset($menu['sub'][$item['id']])): ?>
                <div class="pl-6 mt-2 space-y-2">
                    <?php foreach ($menu['sub'][$item['id']] as $subitem): ?>
                    <a href="<?php echo htmlspecialchars($subitem['url']); ?>" class="block py-1 text-gray-600 hover:text-primary">
                        <?php if ($subitem['icon']): ?>
                        <i class="<?php echo htmlspecialchars($subitem['icon']); ?> mr-2"></i>
                        <?php endif; ?>
                        <?php echo htmlspecialchars($subitem['title']); ?>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </nav>
    </div>
</div>

<script>
// Toggle del menú móvil
document.getElementById('mobile-menu-button').addEventListener('click', function() {
    document.getElementById('mobile-menu').classList.remove('hidden');
});

document.getElementById('close-mobile-menu').addEventListener('click', function() {
    document.getElementById('mobile-menu').classList.add('hidden');
});
</script>

    <!-- Banner de Ofertas -->
    <div class="offer-banner mt-16">
        <div class="container mx-auto px-4 py-3">
            <div class="text-center">
                <p class="font-medium"><i class="fas fa-gift mr-2"></i> OFERTA ESPECIAL: 20% DE DESCUENTO EN TODOS LOS SERVICIOS DE IMEI ESTA SEMANA <a href="#products" class="font-bold underline ml-2">VER AHORA</a></p>
            </div>
        </div>
        
    </div>