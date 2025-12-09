<?php
// Incluir funciones necesarias
require_once 'functions.php';

// Obtener información del admin de forma segura
$admin = getAdminInfoSafe();

// Determinar la ruta base relativa según el directorio actual
$current_dir = dirname($_SERVER['PHP_SELF']);
$is_in_subdirectory = (strpos($current_dir, '/admin/') !== false) || (basename(dirname($_SERVER['PHP_SELF'])) != 'admin');

// Calcular la ruta relativa para regresar al directorio admin
if ($is_in_subdirectory) {
    $base_path = '../';
} else {
    $base_path = '';
}

// Determinar la página activa
$current_page = basename($_SERVER['PHP_SELF']);
$current_directory = basename(dirname($_SERVER['PHP_SELF']));
?>

<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
    </ul>

    <ul class="navbar-nav ml-auto">
        <li class="nav-item">
            <a class="nav-link" href="<?php echo $base_path; ?>../index.php" target="_blank">
                <i class="fas fa-external-link-alt mr-1"></i> Ver Sitio
            </a>
        </li>
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <i class="fas fa-user-circle mr-1"></i> 
                <?php echo htmlspecialchars($admin['username']); ?>
            </a>
            <div class="dropdown-menu dropdown-menu-right">
                <span class="dropdown-item-text">
                    <small>Conectado como</small><br>
                    <strong><?php echo htmlspecialchars($admin['username']); ?></strong>
                </span>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item">
                    <i class="fas fa-user mr-2"></i> Mi Perfil
                </a>
                <a href="#" class="dropdown-item">
                    <i class="fas fa-cog mr-2"></i> Configuración
                </a>
                <div class="dropdown-divider"></div>
                <a href="<?php echo $base_path; ?>logout.php" class="dropdown-item">
                    <i class="fas fa-sign-out-alt mr-2"></i> Cerrar Sesión
                </a>
            </div>
        </li>
    </ul>
</nav>

<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="<?php echo $base_path; ?>dashboard.php" class="brand-link text-center">
        <span class="brand-text font-weight-light">
            <i class="fas fa-mobile-alt mr-1"></i> <b>GD</b> Solutions
        </span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="https://adminlte.io/themes/v3/dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block">
                    <?php echo htmlspecialchars($admin['full_name']); ?>
                </a>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    <a href="<?php echo $base_path; ?>dashboard.php" class="nav-link <?php echo ($current_page == 'dashboard.php' && $current_directory == 'admin') ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="<?php echo $base_path; ?>products/index.php" class="nav-link <?php echo ($current_directory == 'products') ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-mobile-alt"></i>
                        <p>Productos</p>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="<?php echo $base_path; ?>categories/index.php" class="nav-link <?php echo ($current_directory == 'categories') ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-tags"></i>
                        <p>Categorías</p>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="<?php echo $base_path; ?>slides/index.php" class="nav-link <?php echo ($current_directory == 'slides') ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-images"></i>
                        <p>Slides</p>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="<?php echo $base_path; ?>orders/index.php" class="nav-link <?php echo ($current_directory == 'orders') ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-shopping-cart"></i>
                        <p>Pedidos</p>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Clientes</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?php echo $base_path; ?>menu/index.php" class="nav-link <?php echo ($current_directory == 'menu') ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-bars"></i>
                        <p>Menú de Navegación</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?php echo $base_path; ?>downloads/index.php" class="nav-link <?php echo ($current_directory == 'download') ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-download"></i>
                        <p>Descarga de archivos</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?php echo $base_path; ?>whatsapp/index.php" class="nav-link <?php echo ($current_directory == 'whatsapp') ? 'active' : ''; ?>">
                        <i class="nav-icon fab fa-whatsapp"></i>
                        <p>WhatsApp</p>
                    </a>
                </li>
                <div class="sidebar-divider mt-3 mb-3"></div>
                
                <li class="nav-item">
                    <a href="<?php echo $base_path; ?>../index.php" class="nav-link text-success" target="_blank">
                        <i class="nav-icon fas fa-external-link-alt"></i>
                        <p>Ver Sitio Web</p>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="<?php echo $base_path; ?>logout.php" class="nav-link text-danger">
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>Cerrar Sesión</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>