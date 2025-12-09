# Documentación Técnica Completa - Sistema XIAOMIUNLOCK

## Visión General del Sistema

XIAOMIUNLOCK es una plataforma web completa para servicios de desbloqueo de dispositivos móviles, implementando un sistema de e-commerce especializado con gestión de productos, carrito de compras, y optimización SEO.

## Arquitectura del Sistema

### Estructura de Directorios
```
xiaomiunlock/
├── index.php                    # Página principal
├── product.php                  # Página de detalle de producto
├── header.php                   # Cabecera común del sitio
├── footer.php                   # Pie de página común
├── config/
│   └── database.php            # Configuración de base de datos
├── includes/
│   ├── menu_functions.php      # Sistema de navegación dinámico
│   └── whatsapp.php            # Integración con WhatsApp
├── admin/
│   ├── login.php               # Panel de administración - Login
│   └── register.php            # Panel de administración - Registro
├── assets/
│   ├── css/
│   │   ├── styleicon.css      # Estilos personalizados
│   │   └── all.min.css        # Iconos Font Awesome
│   ├── js/
│   │   ├── script.js          # Funcionalidades JavaScript
│   │   └── tailwind.js        # Configuración de Tailwind
│   └── images/
│       ├── favicon/           # Íconos del sitio
│       └── og-default.jpg     # Imagen OG por defecto
├── cart/                       # Módulo de carrito de compras
│   ├── add_to_cart.php
│   ├── get_cart.php
│   ├── update_cart.php
│   └── remove_from_cart.php
└── checkout.php                # Proceso de pago
```

## Análisis por Componente

### 1. **Sistema de Templates (`header.php` / `footer.php`)**

#### 1.1 Header.php - Arquitectura

**Propósito:** Template reutilizable para la cabecera de todas las páginas con SEO dinámico.

**Características Clave:**
```php
// Sistema de variables dinámicas por página
if (!isset($page_title)) {
    $page_title = 'XIAOMIUNLOCK - Servicios Profesionales...';
}
```

**Componentes Principales:**

1. **Meta Tags Dinámicos:**
   ```php
   // Open Graph para redes sociales
   <meta property="og:title" content="<?php echo htmlspecialchars($page_title); ?>">
   <meta property="og:description" content="<?php echo htmlspecialchars($meta_description); ?>">
   
   // Twitter Cards
   <meta property="twitter:card" content="summary_large_image">
   
   // Schema.org para rich snippets
   <script type="application/ld+json">
   {
     "@context": "https://schema.org",
     "@type": "Service",
     "name": "XIAOMIUNLOCK"
   }
   </script>
   ```

2. **Configuración de Assets:**
   ```html
   <!-- Preload estratégico -->
   <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" as="style">
   <link rel="preconnect" href="https://fonts.googleapis.com">
   
   <!-- CDNs principales -->
   <script src="https://cdn.tailwindcss.com"></script>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   ```

3. **Sistema de Navegación:**
   ```php
   <?php require_once 'includes/menu_functions.php'; ?>
   <?php echo renderNavigationMenu(); ?>
   ```

**Optimizaciones SEO:**
- URLs canónicas dinámicas basadas en `$_SERVER`
- Meta tags específicos por página
- Structured data para Google
- Favicon en múltiples formatos

### 2. **Página Principal (`index.php`)**

#### 2.1 Estructura del Contenido

**Secciones Principales:**
1. **Hero Section:** Carrusel de imágenes con CTA
2. **Servicios:** Grid de productos/servicios
3. **Características:** Ventajas competitivas
4. **Testimonios:** Reseñas de clientes
5. **FAQ:** Preguntas frecuentes
6. **Contacto:** Formulario e información

#### 2.2 Sistema de Carrusel

**Implementación JavaScript:**
```javascript
// Carrusel automático con controles manuales
let currentSlide = 0;
const totalSlides = slides.length;

function showSlide(index) {
    // Lógica de transición
    slides.forEach(slide => slide.classList.remove('active'));
    
    // Actualizar indicadores
    indicators.forEach((indicator, i) => {
        indicator.classList.toggle('bg-primary', i === currentSlide);
        indicator.classList.toggle('opacity-100', i === currentSlide);
    });
}
```

**Características:**
- Transición automática cada 5 segundos
- Controles manuales (prev/next)
- Indicadores de posición
- Transiciones CSS suaves

#### 2.3 Sistema de Productos

**Grid Responsive:**
```html
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <!-- Tarjetas de producto -->
    <div class="product-card">
        <img src="<?php echo $product['image']; ?>" alt="...">
        <div class="p-4">
            <h3><?php echo $product['name']; ?></h3>
            <p class="text-primary font-bold">$<?php echo $product['price']; ?></p>
            <button class="add-to-cart" data-id="<?php echo $product['id']; ?>">
                <i class="fas fa-cart-plus"></i>
            </button>
        </div>
    </div>
</div>
```

### 3. **Página de Producto (`product.php`)**

#### 3.1 Arquitectura de Datos

**Flujo de Obtención de Datos:**
```php
// 1. Conexión a BD
require_once 'config/database.php';

// 2. Validación de parámetro
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// 3. Consulta principal con subconsulta para imagen
$query = "SELECT p.*, 
    (SELECT image_url FROM product_images WHERE product_id = p.id LIMIT 1) AS main_image
    FROM products p WHERE p.id = :id";

// 4. Productos relacionados
$related_query = "SELECT p.*, ... FROM products p 
    WHERE p.category_id = :category_id AND p.id != :id LIMIT 3";
```

#### 3.2 Galería de Imágenes Avanzada

**Estructura de Grid:**
```html
<div class="grid grid-cols-4 gap-2">
    <!-- Minuaturas (25% del ancho) -->
    <div class="col-span-1 flex flex-col gap-2">
        <?php foreach ($product_images as $img): ?>
        <img src="<?= $img['image_url']; ?>" 
             class="lightbox-img cursor-pointer"
             onclick="openLightbox(this.src)">
        <?php endforeach; ?>
    </div>
    
    <!-- Vista Principal (75% del ancho) -->
    <div class="col-span-3 grid grid-rows-3 gap-2">
        <div class="row-span-2"> <!-- Imagen principal --> </div>
        <div class="grid grid-cols-2 gap-2"> <!-- Imágenes secundarias --> </div>
    </div>
</div>
```

#### 3.3 Sistema de Tabs Dinámico

**Implementación:**
```javascript
document.querySelectorAll('[data-tab]').forEach(tab => {
    tab.addEventListener('click', function() {
        // 1. Remover clase activa de todas las pestañas
        document.querySelectorAll('[data-tab]').forEach(t => {
            t.classList.remove('border-primary', 'text-primary');
        });
        
        // 2. Añadir clase activa a la pestaña clickeada
        this.classList.add('border-primary', 'text-primary');
        
        // 3. Mostrar contenido correspondiente
        const tabId = this.getAttribute('data-tab');
        const tabContent = document.getElementById(`tab-${tabId}`);
        tabContent.classList.remove('hidden');
    });
});
```

**Tabs Disponibles:**
- **Descripción:** Contenido HTML del producto
- **Especificaciones:** Tablas técnicas
- **Reseñas:** Sistema de rating y comentarios

#### 3.4 Integración Multimedia

**Video de YouTube:**
```php
<?php if (!empty($product['youtube_url'])): ?>
    <?php
    // Extraer ID del video de diferentes formatos
    if (strpos($youtube_url, 'youtube.com') !== false) {
        parse_str(parse_url($youtube_url, PHP_URL_QUERY), $params);
        $video_id = $params['v'] ?? '';
    } elseif (strpos($youtube_url, 'youtu.be') !== false) {
        $video_id = substr(parse_url($youtube_url, PHP_URL_PATH), 1);
    }
    ?>
    
    <iframe src="https://www.youtube.com/embed/<?php echo $video_id; ?>"
            class="w-full h-64 rounded-lg">
    </iframe>
<?php endif; ?>
```

### 4. **Sistema de Carrito de Compras**

#### 4.1 Arquitectura AJAX

**Estructura de Archivos:**
```
cart/
├── add_to_cart.php        # Agregar producto
├── get_cart.php          # Obtener contenido
├── update_cart.php       # Actualizar cantidad
└── remove_from_cart.php  # Eliminar producto
```

**Flujo de Datos:**
```javascript
// Agregar al carrito
const xhr = new XMLHttpRequest();
xhr.open('POST', 'add_to_cart.php', true);
xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
xhr.send(`product_id=${id}&product_name=${name}&product_price=${price}&quantity=${quantity}`);
```

#### 4.2 Gestión de Sesiones

**Inicialización:**
```php
session_start();
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
```

**Estructura del Carrito en Sesión:**
```php
$_SESSION['cart'] = [
    'product_id' => [
        'id' => 1,
        'name' => 'Desbloqueo Samsung',
        'price' => 29.99,
        'quantity' => 2
    ]
];
```

#### 4.3 Modal del Carrito

**Interfaz:**
```html
<div id="cart-modal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-gray-900 opacity-50"></div>
    <div class="absolute right-0 top-0 h-full w-full md:w-96 bg-white">
        <!-- Contenido del carrito -->
        <div id="cart-items">
            <!-- Items dinámicos -->
        </div>
        
        <!-- Totales -->
        <div class="border-t pt-4">
            <div id="cart-total">$0.00</div>
            <button id="checkout-button">Proceder al Pago</button>
        </div>
    </div>
</div>
```

### 5. **Sistema de Navegación (`includes/menu_functions.php`)**

#### 5.1 Estructura de Datos del Menú

```php
function getNavigationMenu() {
    return [
        'main' => [
            ['id' => 1, 'title' => 'Inicio', 'url' => 'index.php', 'icon' => 'fas fa-home'],
            ['id' => 2, 'title' => 'Servicios', 'url' => '#services', 'icon' => 'fas fa-mobile-alt'],
            ['id' => 3, 'title' => 'Productos', 'url' => '#products', 'icon' => 'fas fa-shopping-cart'],
            ['id' => 4, 'title' => 'Nosotros', 'url' => '#about', 'icon' => 'fas fa-info-circle'],
            ['id' => 5, 'title' => 'Contacto', 'url' => '#contact', 'icon' => 'fas fa-envelope']
        ],
        'sub' => [
            2 => [ // Submenú de Servicios
                ['title' => 'Desbloqueo IMEI', 'url' => 'imei.php', 'icon' => 'fas fa-unlock'],
                ['title' => 'Eliminación FRP', 'url' => 'frp.php', 'icon' => 'fas fa-lock-open']
            ]
        ]
    ];
}
```

#### 5.2 Renderizado Dinámico

```php
function renderNavigationMenu() {
    $menu = getNavigationMenu();
    $html = '<nav class="hidden md:flex space-x-8">';
    
    foreach ($menu['main'] as $item) {
        $html .= '<div class="relative group">';
        $html .= '<a href="' . $item['url'] . '" class="flex items-center text-gray-700 hover:text-primary">';
        $html .= '<i class="' . $item['icon'] . ' mr-2"></i>';
        $html .= $item['title'];
        $html .= '</a>';
        
        // Submenú si existe
        if (isset($menu['sub'][$item['id']])) {
            $html .= '<div class="absolute hidden group-hover:block ...">';
            foreach ($menu['sub'][$item['id']] as $subitem) {
                $html .= '<a href="' . $subitem['url'] . '">' . $subitem['title'] . '</a>';
            }
            $html .= '</div>';
        }
        
        $html .= '</div>';
    }
    
    return $html . '</nav>';
}
```

### 6. **Sistema de Base de Datos**

#### 6.1 Esquema de Tablas

```sql
-- Tabla de productos
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    category_id INT,
    youtube_url VARCHAR(500),
    long_description LONGTEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de imágenes de productos
CREATE TABLE product_images (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    alt_text VARCHAR(255),
    display_order INT DEFAULT 0,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Tabla de categorías
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE
);
```

#### 6.2 Configuración de Conexión

```php
// config/database.php
class Database {
    private static $instance = null;
    private $pdo;
    
    private function __construct() {
        try {
            $this->pdo = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance->pdo;
    }
}
```

### 7. **Sistema de Estilos y Diseño**

#### 7.1 Configuración de Tailwind

```javascript
// Configuración personalizada
tailwind.config = {
    theme: {
        extend: {
            colors: {
                primary: '#ff6700',     // Naranja corporativo
                secondary: '#333333',   // Gris oscuro
                accent: '#2b90d9',      // Azul acento
                background: '#f5f5f5'   // Fondo claro
            },
            fontFamily: {
                'sans': ['Poppins', 'sans-serif']
            },
            animation: {
                'fade-in': 'fadeIn 0.5s ease',
                'slide-up': 'slideUp 0.3s ease'
            }
        }
    }
}
```

#### 7.2 Patrones de Diseño Reutilizables

**Tarjetas de Producto:**
```css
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
```

**Botones Primarios:**
```css
.btn-primary {
    background-color: #ff6700;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    background-color: #e65c00;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(230, 92, 0, 0.3);
}
```

### 8. **Sistema de Seguridad**

#### 8.1 Protección Contra Inyecciones SQL

```php
// Uso de prepared statements
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
$stmt->bindParam(':id', $product_id, PDO::PARAM_INT);
$stmt->execute();
```

#### 8.2 Protección XSS

```php
// Escapado de salida HTML
echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8');

// En URLs
echo htmlspecialchars($canonical_url);
```

#### 8.3 Validación de Entrada

```php
// Validación de IDs
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($product_id <= 0) {
    header("Location: index.php");
    exit();
}

// Validación de cantidades
$quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
$quantity = max(1, min($quantity, 99)); // Límite 1-99
```

### 9. **Optimización de Performance**

#### 9.1 Estrategias Implementadas

**Lazy Loading:**
```html
<img src="placeholder.jpg" data-src="imagen-real.jpg" class="lazy-load">
```

**Preload de Recursos Críticos:**
```html
<link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" as="style">
<link rel="preconnect" href="https://fonts.googleapis.com">
```

**Minificación y Compresión:**
- Uso de CDNs para librerías externas
- CSS crítico en línea
- JavaScript optimizado

#### 9.2 Caching

```php
// Headers de cache
header("Cache-Control: public, max-age=3600");
header("Expires: " . gmdate('D, d M Y H:i:s', time() + 3600) . ' GMT');

// Para recursos estáticos
// .htaccess o configuración de servidor
```

### 10. **Integraciones Externas**

#### 10.1 WhatsApp Business API

```php
// includes/whatsapp.php
$whatsapp_number = "1234567890";
$whatsapp_message = urlencode("Hola, me interesa el servicio: " . $product['name']);
$whatsapp_url = "https://wa.me/{$whatsapp_number}?text={$whatsapp_message}";
```

#### 10.2 YouTube API
- Embed automático de videos
- Detección de IDs desde diferentes formatos
- Responsive design para iframes

#### 10.3 Font Awesome
- Iconografía consistente
- Versión 6.4.0 desde CDN
- Preload para mejor performance

### 11. **Sistema de Monitoreo y Logs**

#### 11.1 Logs de Errores

```php
// Configuración de errores
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/logs/php-errors.log');

// Log personalizado
function logActivity($action, $details) {
    $log_entry = date('Y-m-d H:i:s') . " - $action: " . json_encode($details) . "\n";
    file_put_contents(__DIR__ . '/logs/activity.log', $log_entry, FILE_APPEND);
}
```

#### 11.2 Métricas a Seguir

```php
// Ejemplo de tracking básico
$_SESSION['page_views'] = ($_SESSION['page_views'] ?? 0) + 1;
$_SESSION['last_product_viewed'] = $product_id;
```

### 12. **Plan de Escalabilidad**

#### 12.1 Arquitectura Futura

**Separación de Responsabilidades:**
```
app/
├── Controllers/
├── Models/
├── Views/
├── Services/
└── Repositories/
```

**Implementación de Cache:**
```php
// Con Redis/Memcached
$cache = new Redis();
$cache->connect('127.0.0.1', 6379);

$cache_key = "product_{$product_id}";
if ($cached_product = $cache->get($cache_key)) {
    return json_decode($cached_product, true);
}
```

#### 12.2 Load Balancing
- Configuración de múltiples servidores web
- Base de datos replicada
- CDN para assets estáticos

### 13. **Documentación de APIs**

#### 13.1 Endpoints Internos

```
# Productos
GET  /product.php?id={id}          # Detalle de producto
GET  /api/products/related/{id}    # Productos relacionados

# Carrito
POST /cart/add                    # Agregar al carrito
GET  /cart/contents               # Ver carrito
PUT  /cart/update/{id}           # Actualizar cantidad
DELETE /cart/remove/{id}         # Eliminar del carrito

# Checkout
POST /checkout/process           # Procesar pago
GET  /checkout/status/{order_id} # Estado de orden
```

#### 13.2 Respuestas JSON Estándar

```json
{
    "success": true,
    "message": "Operación completada",
    "data": {
        // Datos específicos
    },
    "errors": []
}
```

### 14. **Guía de Implementación**

#### 14.1 Requisitos del Servidor

**Mínimos:**
- PHP 7.4+
- MySQL 5.7+
- Apache 2.4+ o Nginx 1.18+
- mod_rewrite habilitado
- 512MB RAM mínimo

**Recomendados:**
- PHP 8.0+
- MySQL 8.0+
- 1GB+ RAM
- SSD storage
- HTTPS/SSL

#### 14.2 Pasos de Instalación

1. **Clonar/Descargar Proyecto:**
   ```bash
   git clone https://github.com/tu-repo/xiaomiunlock.git
   cd xiaomiunlock
   ```

2. **Configurar Base de Datos:**
   ```sql
   CREATE DATABASE xiaomiunlock_db;
   CREATE USER 'xiaomiunlock_user'@'localhost' IDENTIFIED BY 'contraseña_segura';
   GRANT ALL PRIVILEGES ON xiaomiunlock_db.* TO 'xiaomiunlock_user'@'localhost';
   FLUSH PRIVILEGES;
   ```

3. **Configurar Variables de Entorno:**
   ```php
   // config/database.php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'xiaomiunlock_db');
   define('DB_USER', 'xiaomiunlock_user');
   define('DB_PASS', 'contraseña_segura');
   ```

4. **Importar Estructura de Base de Datos:**
   ```bash
   mysql -u usuario -p xiaomiunlock_db < database/schema.sql
   ```

5. **Configurar Permisos:**
   ```bash
   chmod 755 -R .
   chmod 777 logs/  # Si existe directorio de logs
   ```

#### 14.3 Configuración de Producción

**.htaccess para Apache:**
```apache
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}/$1 [R=301,L]

# Protección de archivos sensibles
<FilesMatch "\.(php|inc|sql|log)$">
    Order Allow,Deny
    Deny from all
</FilesMatch>

<FilesMatch "^(index|product)\.php$">
    Order Allow,Deny
    Allow from all
</FilesMatch>
```

**Configuración Nginx:**
```nginx
server {
    listen 80;
    server_name xiaomiunlock.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name xiaomiunlock.com;
    
    ssl_certificate /path/to/certificate.crt;
    ssl_certificate_key /path/to/private.key;
    
    root /var/www/xiaomiunlock;
    index index.php;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_pass unix:/var/run/php/php8.0-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }
}
```

### 15. **Mantenimiento y Soporte**

#### 15.1 Rutinas de Mantenimiento

**Backup Automático:**
```bash
#!/bin/bash
# backup.sh
DATE=$(date +%Y%m%d_%H%M%S)
mysqldump -u usuario -pcontraseña xiaomiunlock_db > backup_$DATE.sql
tar -czf backup_$DATE.tar.gz . --exclude='node_modules' --exclude='.git'
```

**Limpieza de Logs:**
```bash
# Mantener solo últimos 30 días
find /path/to/logs -name "*.log" -mtime +30 -delete
```

#### 15.2 Monitoreo de Salud

**Script de Verificación:**
```php
// health-check.php
$checks = [
    'database' => checkDatabaseConnection(),
    'disk_space' => checkDiskSpace(),
    'memory_usage' => checkMemoryUsage(),
    'last_cron' => checkLastCronRun()
];

header('Content-Type: application/json');
echo json_encode(['status' => 'healthy', 'checks' => $checks]);
```

### 16. **Consideraciones de Negocio**

#### 16.1 Flujo de Conversion
```
Visitante → Página Producto → Agrega al Carrito → Checkout → Confirmación → WhatsApp Soporte
```

#### 16.2 Métricas Clave (KPIs)
- **Tasa de Conversión:** Producto → Carrito
- **Valor Promedio de Orden:** $29.99
- **Tiempo de Procesamiento:** 1-24 horas
- **Tasa de Satisfacción:** 4.8/5 estrellas

#### 16.3 Integración con Sistemas de Pago
- **PayPal:** Para pagos internacionales
- **Transferencia Bancaria:** Para mercado local
- **Criptomonedas:** Opción futura

---

## Resumen Técnico

### Fortalezas del Sistema
1. **Arquitectura Modular:** Separación clara de responsabilidades
2. **SEO Optimizado:** Meta tags dinámicos y structured data
3. **Performance:** Carga rápida con lazy loading y CDNs
4. **Seguridad:** Prepared statements y validación de entrada
5. **UX Moderna:** Diseño responsive con Tailwind CSS
6. **Escalable:** Preparado para crecimiento de tráfico

### Áreas de Mejora
1. **Implementar Cache Avanzado:** Redis/Memcached
2. **Sistema de Usuarios:** Perfiles y historial de compras
3. **Panel de Administración:** Gestión completa de productos
4. **API RESTful:** Para integraciones externas
5. **Testing Automatizado:** Unit tests y integration tests

### Stack Tecnológico
- **Frontend:** HTML5, Tailwind CSS, JavaScript Vanilla
- **Backend:** PHP 7.4+, PDO, MySQL
- **Servidor:** Apache/Nginx
- **Herramientas:** Composer (futuro), Git
- **Servicios Externos:** YouTube API, WhatsApp Business

---
  
**Estado del Proyecto:** Producción  
**Última Actualización:** Diciembre 2025  
**Versión del Sistema:** 1.0.0    
**Documentación Mantenida por:** Piter