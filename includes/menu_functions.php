<?php
// includes/menu_functions.php
require_once 'config/database.php';

function getNavigationMenu() {
    global $pdo;
    
    try {
        $query = "SELECT * FROM menu_options 
                 WHERE is_active = TRUE 
                 ORDER BY parent_id IS NULL DESC, display_order, title";
        
        $stmt = $pdo->query($query);
        $options = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Separar opciones principales y subopciones
        $main_menu = [];
        $sub_menu = [];
        
        foreach ($options as $option) {
            if ($option['parent_id'] === null) {
                $main_menu[$option['id']] = $option;
            } else {
                $sub_menu[$option['parent_id']][] = $option;
            }
        }
        
        return [
            'main' => $main_menu,
            'sub' => $sub_menu
        ];
        
    } catch (PDOException $e) {
        error_log("Error getting navigation menu: " . $e->getMessage());
        return ['main' => [], 'sub' => []];
    }
}

function renderNavigationMenu() {
    $menu = getNavigationMenu();
    $current_page = basename($_SERVER['PHP_SELF']);
    
    $html = '<nav class="hidden md:flex items-center space-x-8">';
    
    foreach ($menu['main'] as $item) {
        $is_active = ($current_page === $item['url'] || 
                     (strpos($item['url'], '#') === 0 && $_SERVER['REQUEST_URI'] === '/'));
        
        $html .= '<div class="relative group">';
        $html .= '<a href="' . htmlspecialchars($item['url']) . '" ';
        $html .= 'class="' . ($is_active ? 'text-primary font-medium border-b-2 border-primary' : 'text-gray-600 hover:text-primary') . ' py-1 transition duration-300">';
        
        if ($item['icon']) {
            $html .= '<i class="' . htmlspecialchars($item['icon']) . ' mr-1"></i> ';
        }
        
        $html .= htmlspecialchars($item['title']) . '</a>';
        
        // Mostrar submenú si existe
        if (isset($menu['sub'][$item['id']])) {
            $html .= '<div class="absolute hidden group-hover:block bg-white shadow-lg rounded-lg p-2 min-w-48 z-50">';
            foreach ($menu['sub'][$item['id']] as $subitem) {
                $html .= '<a href="' . htmlspecialchars($subitem['url']) . '" ';
                $html .= 'class="block px-4 py-2 text-gray-700 hover:bg-primary hover:text-white rounded transition duration-200">';
                
                if ($subitem['icon']) {
                    $html .= '<i class="' . htmlspecialchars($subitem['icon']) . ' mr-2"></i>';
                }
                
                $html .= htmlspecialchars($subitem['title']) . '</a>';
            }
            $html .= '</div>';
        }
        
        $html .= '</div>';
    }
    
    $html .= '</nav>';
    
    return $html;
}
?>