<?php
// ... otras funciones existentes ...

function getAdminInfoSafe() {
    $admin = getAdminInfo();
    
    if (!$admin) {
        // Devolver un array vacío con estructura básica para evitar errores
        return [
            'username' => 'Administrador',
            'full_name' => 'Usuario',
            'email' => ''
        ];
    }
    
    return $admin;
}

// Función para detectar si estamos en un subdirectorio
function is_in_subdirectory() {
    $current_dir = dirname($_SERVER['PHP_SELF']);
    return (strpos($current_dir, '/admin/') !== false) || (basename(dirname($_SERVER['PHP_SELF'])) != 'admin');
}

// Función para obtener la ruta base relativa
function get_base_path() {
    if (is_in_subdirectory()) {
        return '../';
    } else {
        return '';
    }
}

function getWhatsAppButtons() {
    global $pdo;
    
    try {
        $stmt = $pdo->query("SELECT * FROM whatsapp_buttons WHERE is_active = TRUE ORDER BY display_order, country_name");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error getting WhatsApp buttons: " . $e->getMessage());
        return [];
    }
}

// ... otras funciones existentes ...

function validateMenuHierarchy($pdo, $id, $parent_id) {
    if (!$parent_id) {
        return true; // No hay padre, válido
    }
    
    // Evitar que una opción sea padre de sí misma
    if ($id == $parent_id) {
        return false;
    }
    
    // Evitar loops en la jerarquía
    $current_parent = $parent_id;
    $checked_ids = [$id];
    
    while ($current_parent) {
        if (in_array($current_parent, $checked_ids)) {
            return false; // Loop detectado
        }
        
        $checked_ids[] = $current_parent;
        
        $stmt = $pdo->prepare("SELECT parent_id FROM menu_options WHERE id = ?");
        $stmt->execute([$current_parent]);
        $result = $stmt->fetch();
        
        $current_parent = $result ? $result['parent_id'] : null;
    }
    
    return true;
}

function formatFileSize($size) {
    // Si ya es una cadena formateada (como "85.2 MB"), simplemente devolverla
    if (is_string($size) && preg_match('/[a-zA-Z]/', $size)) {
        return $size;
    }
    
    // Si es numérico, formatearlo correctamente
    $bytes = (float)$size;
    if ($bytes == 0) return "0 B";
    
    $s = array('B', 'KB', 'MB', 'GB', 'TB', 'PB');
    $e = floor(log($bytes, 1024));
    return round($bytes/pow(1024, $e), 2)." ".$s[$e];
}

function uploadImage($file, $folder = 'uploads') {
    $result = ['success' => false, 'file_path' => '', 'error' => ''];
    
    // Directorio de destino
    $upload_dir = "../../uploads/$folder/";
    
    // Crear directorio si no existe
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    // Validar tipo de archivo
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $file_type = $file['type'];
    
    if (!in_array($file_type, $allowed_types)) {
        $result['error'] = 'Tipo de archivo no permitido. Solo se permiten: JPG, PNG, GIF, WEBP';
        return $result;
    }
    
    // Validar tamaño (máximo 2MB)
    $max_size = 2 * 1024 * 1024;
    if ($file['size'] > $max_size) {
        $result['error'] = 'El archivo excede el tamaño máximo de 2MB';
        return $result;
    }
    
    // Generar nombre único para el archivo
    $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $file_name = uniqid() . '_' . time() . '.' . $file_extension;
    $file_path = $upload_dir . $file_name;
    
    // Mover el archivo
    if (move_uploaded_file($file['tmp_name'], $file_path)) {
        $result['success'] = true;

        // Detecta si el sitio está usando https o http
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' 
                    || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";

        // Detecta el dominio actual
        $domain = $_SERVER['HTTP_HOST'];

        // Retrocede dos niveles (sale de /admin/products/)
        $baseDir = dirname(dirname(dirname($_SERVER['SCRIPT_NAME'])));

        // Construye la URL pública correcta
        $file_url = $protocol . $domain . $baseDir . "/uploads/$folder/" . $file_name;

        // Guarda la URL en el resultado
        $result['file_path'] = $file_url;
    } else {
        $result['error'] = 'Error al subir el archivo';
    }
    
    return $result;
}


?>