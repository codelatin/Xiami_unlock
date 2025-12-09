<?php
/* migrate_file_sizes.php - Ejecutar una sola vez para corregir los datos
require_once './config/database.php';

$stmt = $pdo->query("SELECT id, file_size FROM downloads WHERE file_size REGEXP '[a-zA-Z]'");
$files = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($files as $file) {
    $size_text = $file['file_size'];
    $size_bytes = 0;
    
    if (preg_match('/([\d.]+)\s*([KMGTP]B)/i', $size_text, $matches)) {
        $size = (float)$matches[1];
        $unit = strtoupper($matches[2]);
        
        switch ($unit) {
            case 'KB': $size_bytes = $size * 1024; break;
            case 'MB': $size_bytes = $size * 1024 * 1024; break;
            case 'GB': $size_bytes = $size * 1024 * 1024 * 1024; break;
            case 'TB': $size_bytes = $size * 1024 * 1024 * 1024 * 1024; break;
            case 'PB': $size_bytes = $size * 1024 * 1024 * 1024 * 1024 * 1024; break;
            default: $size_bytes = $size;
        }
        
        // Actualizar la base de datos
        $update_stmt = $pdo->prepare("UPDATE downloads SET file_size = ? WHERE id = ?");
        $update_stmt->execute([$size_bytes, $file['id']]);
    }
}

echo "Migración completada. Los tamaños de archivo han sido convertidos a bytes.";