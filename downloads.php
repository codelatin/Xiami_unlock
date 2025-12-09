<?php
session_start();
require_once 'config/database.php';
require_once 'admin/includes/functions.php';

// Obtener el nombre del archivo desde la URL
$file_name = isset($_GET['file']) ? $_GET['file'] : '';

// Consultar el archivo desde la base de datos por nombre
$query = "SELECT * FROM downloads WHERE file_name = :file_name AND is_public = TRUE";
$stmt = $pdo->prepare($query);
$stmt->bindParam(':file_name', $file_name, PDO::PARAM_STR);
$stmt->execute();
$file = $stmt->fetch(PDO::FETCH_ASSOC);

// Si no se encuentra el archivo, redirigir a la página principal
if (!$file) {
    header('Location: index.php');
    exit();
}

// Incrementar el contador de descargas al ver la página
$update_query = "UPDATE downloads SET download_count = download_count + 1 WHERE file_name = :file_name";
$update_stmt = $pdo->prepare($update_query);
$update_stmt->bindParam(':file_name', $file_name, PDO::PARAM_STR);
$update_stmt->execute();

// Obtener la extensión del archivo para el icono
$file_extension = pathinfo($file['file_name'], PATHINFO_EXTENSION);

// Consulta para obtener archivos aleatorios (excluyendo el actual)
$random_query = "SELECT * FROM downloads WHERE file_name != :file_name AND is_public = TRUE ORDER BY RAND() LIMIT 3";
$random_stmt = $pdo->prepare($random_query);
$random_stmt->bindParam(':file_name', $file_name, PDO::PARAM_STR);
$random_stmt->execute();
$random_files = $random_stmt->fetchAll(PDO::FETCH_ASSOC);

// Función para obtener el icono según la extensión
function getFileIcon($extension) {
    $extension = strtolower($extension);
    $icon = "fa-file";
    
    $icon_map = [
        'zip' => 'fa-file-archive',
        'rar' => 'fa-file-archive',
        '7z' => 'fa-file-archive',
        'pdf' => 'fa-file-pdf',
        'doc' => 'fa-file-word',
        'docx' => 'fa-file-word',
        'xls' => 'fa-file-excel',
        'xlsx' => 'fa-file-excel',
        'ppt' => 'fa-file-powerpoint',
        'pptx' => 'fa-file-powerpoint',
        'txt' => 'fa-file-alt',
        'jpg' => 'fa-file-image',
        'jpeg' => 'fa-file-image',
        'png' => 'fa-file-image',
        'gif' => 'fa-file-image',
        'mp4' => 'fa-file-video',
        'avi' => 'fa-file-video',
        'mov' => 'fa-file-video',
        'mp3' => 'fa-file-audio',
        'wav' => 'fa-file-audio',
        'exe' => 'fa-cog',
        'msi' => 'fa-cog',
        'apk' => 'fa-mobile-alt',
        'ipa' => 'fa-mobile-alt'
    ];
    
    if (isset($icon_map[$extension])) {
        $icon = $icon_map[$extension];
    }
    
    return $icon;
}

// Establecer el título de la página
$page_title = $file['title'] . ' - Descarga - XIAOMIUNLOCK';
?>

<?php require_once 'header.php'; ?>

<main class="pt-20">
    <div class="container mx-auto px-4 py-12">
        <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-lg overflow-hidden">
            <!-- Header with background -->
            <div class="bg-blue-600 py-6 px-8 text-white">
                <div class="flex items-center">
                    <i class="fas fa-cloud-download-alt text-3xl mr-4"></i>
                    <div>
                        <h1 class="text-2xl font-bold">Descarga de Archivo</h1>
                        <p class="text-blue-100">XIAOMIUNLOCK - Servicios de desbloqueo</p>
                    </div>
                </div>
            </div>
            
            <!-- File information -->
            <div class="p-8">
                <div class="flex items-start mb-8">
                    <div class="bg-blue-100 p-5 rounded-2xl mr-6">
                        <i class="fas <?php echo getFileIcon($file_extension); ?> text-blue-600 text-4xl"></i>
                    </div>
                    <div class="flex-1">
                        <h2 class="text-2xl font-bold text-gray-800 mb-2"><?php echo htmlspecialchars($file['title']); ?></h2>
                        <p class="text-gray-600 mb-4"><?php echo htmlspecialchars($file['description']); ?></p>
                        
                        <div class="grid grid-cols-2 gap-4 text-sm text-gray-500">
                            <div class="flex items-center">
                                <i class="fas fa-database mr-2"></i>
                                <span>Tamaño: <?php echo formatFileSize($file['file_size']); ?></span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-download mr-2"></i>
                                <span>Descargas: <?php echo $file['download_count'] + 1; ?></span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-calendar-alt mr-2"></i>
                                <span>Subido: <?php echo date('d/m/Y', strtotime($file['upload_date'])); ?></span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-lock mr-2"></i>
                                <span>Seguro: Verificado</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Download button -->
                <div class="text-center mt-10">
                    <a href="<?php echo htmlspecialchars($file['file_url']); ?>" class="bg-green-600 hover:bg-green-700 text-white font-bold py-4 px-10 rounded-full text-lg inline-flex items-center transition duration-300">
                        <i class="fas fa-download mr-3"></i> Descargar Ahora
                    </a>
                    <p class="text-gray-500 text-sm mt-3">El archivo se descargará automáticamente</p>
                </div>
            </div>
            
            <!-- Additional information -->
            <div class="bg-gray-50 p-8 border-t">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Información importante</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex items-start">
                        <div class="bg-blue-100 p-2 rounded-lg mr-3">
                            <i class="fas fa-shield-alt text-blue-600"></i>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-800">Archivo seguro</h4>
                            <p class="text-gray-600 text-sm">Este archivo ha sido escaneado y está libre de virus.</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="bg-blue-100 p-2 rounded-lg mr-3">
                            <i class="fas fa-bolt text-blue-600"></i>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-800">Descarga rápida</h4>
                            <p class="text-gray-600 text-sm">Nuestros servidores garantizan máxima velocidad de descarga.</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="bg-blue-100 p-2 rounded-lg mr-3">
                            <i class="fas fa-infinity text-blue-600"></i>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-800">Disponibilidad permanente</h4>
                            <p class="text-gray-600 text-sm">Este archivo estará disponible para siempre en nuestros servidores.</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="bg-blue-100 p-2 rounded-lg mr-3">
                            <i class="fas fa-question-circle text-blue-600"></i>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-800">¿Problemas con la descarga?</h4>
                            <p class="text-gray-600 text-sm"><a href="contact.php" class="text-blue-600 hover:underline">Contáctanos</a> para recibir ayuda.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Random files section -->
        <?php if (!empty($random_files)): ?>
        <div class="max-w-3xl mx-auto mt-8">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Otros archivos disponibles</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <?php foreach ($random_files as $random_file): 
                    $random_file_extension = pathinfo($random_file['file_name'], PATHINFO_EXTENSION);
                ?>
                <div class="bg-white rounded-lg shadow-md p-4 hover:shadow-lg transition-shadow">
                    <div class="bg-blue-100 p-3 rounded-lg mb-3 inline-block">
                        <i class="fas <?php echo getFileIcon($random_file_extension); ?> text-blue-600 text-xl"></i>
                    </div>
                    <h4 class="font-semibold text-gray-800 mb-2 truncate"><?php echo htmlspecialchars($random_file['title']); ?></h4>
                    <p class="text-gray-500 text-sm mb-3"><?php echo formatFileSize($file['file_size']); ?></p>
                    <a href="downloads.php?file=<?php echo urlencode($random_file['file_name']); ?>" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        Ver detalles <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Advertisements (like MediaFire) -->
        <div class="max-w-3xl mx-auto mt-8">
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-center">
                <p class="text-yellow-800 text-sm">Descarga más rápida con <span class="font-semibold">XIAOMIUNLOCK Premium</span> - Sin esperas y máxima velocidad</p>
            </div>
        </div>
    </div>
</main>

<?php require_once 'footer.php'; ?>