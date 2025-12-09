<?php
require_once '../../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAuth();

$errors = [];
$success = '';

// Obtener categorías de la base de datos
$categories = [];
try {
    $stmt = $pdo->query("SELECT id, name FROM categories WHERE is_active = 1 ORDER BY name");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $errors[] = 'Error al cargar las categorías: ' . $e->getMessage();
}

// Obtener el ID del producto a editar
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$id) {
    header('Location: index.php');
    exit();
}

// Obtener los datos actuales del producto
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    $_SESSION['error_message'] = 'Producto no encontrado';
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $youtube_url = trim($_POST['youtube_url']);
    $long_description = trim($_POST['long_description']);
    $price = floatval($_POST['price']);
    $category_id = intval($_POST['category_id']);
    
    // Inicializar URLs de imágenes con valores actuales
    $image_url = $product['image_url'];
    $image2_url = $product['image2_url'];
    $image3_url = $product['image3_url'];
    $image4_url = $product['image4_url'];
    
    // Validaciones
    if (empty($name)) $errors[] = 'El nombre es requerido';
    if (empty($description)) $errors[] = 'La descripción es requerida';
    if ($price <= 0) $errors[] = 'El precio debe ser mayor a 0';
    if ($category_id <= 0) $errors[] = 'Debes seleccionar una categoría válida';
    
    // Validar que la categoría existe
    $category_exists = false;
    foreach ($categories as $cat) {
        if ($cat['id'] == $category_id) {
            $category_exists = true;
            break;
        }
    }
    if (!$category_exists) $errors[] = 'La categoría seleccionada no es válida';
    
    if (empty($errors)) {
        try {
            // Procesar imagen principal
            if (isset($_FILES['image_url']) && $_FILES['image_url']['error'] === UPLOAD_ERR_OK) {
                $upload_result = uploadImage($_FILES['image_url'], 'products');
                if ($upload_result['success']) {
                    $image_url = $upload_result['file_path'];
                } else {
                    $errors[] = 'Error al subir imagen principal: ' . $upload_result['error'];
                }
            }
            
            // Procesar imagen 2 (opcional)
            if (isset($_FILES['image2_url']) && $_FILES['image2_url']['error'] === UPLOAD_ERR_OK) {
                $upload_result = uploadImage($_FILES['image2_url'], 'products');
                if ($upload_result['success']) {
                    $image2_url = $upload_result['file_path'];
                } else {
                    $errors[] = 'Error al subir imagen 2: ' . $upload_result['error'];
                }
            }
            
            // Procesar imagen 3 (opcional)
            if (isset($_FILES['image3_url']) && $_FILES['image3_url']['error'] === UPLOAD_ERR_OK) {
                $upload_result = uploadImage($_FILES['image3_url'], 'products');
                if ($upload_result['success']) {
                    $image3_url = $upload_result['file_path'];
                } else {
                    $errors[] = 'Error al subir imagen 3: ' . $upload_result['error'];
                }
            }
            
            // Procesar imagen 4 (opcional)
            if (isset($_FILES['image4_url']) && $_FILES['image4_url']['error'] === UPLOAD_ERR_OK) {
                $upload_result = uploadImage($_FILES['image4_url'], 'products');
                if ($upload_result['success']) {
                    $image4_url = $upload_result['file_path'];
                } else {
                    $errors[] = 'Error al subir imagen 4: ' . $upload_result['error'];
                }
            }
            
            // Si no hay errores en la subida de imágenes, actualizar el producto
            if (empty($errors)) {
                $stmt = $pdo->prepare("UPDATE products SET 
                    name = ?, 
                    description = ?, 
                    youtube_url = ?, 
                    long_description = ?, 
                    price = ?, 
                    image_url = ?, 
                    image2_url = ?, 
                    image3_url = ?, 
                    image4_url = ?, 
                    category_id = ? 
                    WHERE id = ?");
                
                $stmt->execute([
                    $name, 
                    $description, 
                    $youtube_url,
                    $long_description,
                    $price, 
                    $image_url, 
                    $image2_url,
                    $image3_url,
                    $image4_url,
                    $category_id,
                    $id
                ]);
                
                $_SESSION['success_message'] = 'Producto actualizado correctamente';
                header('Location: index.php');
                exit();
            }
            
        } catch (PDOException $e) {
            $errors[] = 'Error al actualizar el producto: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar Producto - GD Solutions Admin</title>
    
    <?php include '../includes/header.php'; ?>
    
    <style>
    .image-preview {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 5px;
        margin-right: 10px;
        margin-bottom: 10px;
        border: 2px solid #ddd;
    }
    .image-preview-container {
        display: flex;
        flex-wrap: wrap;
        margin-top: 10px;
    }
    .file-input-wrapper {
        position: relative;
        overflow: hidden;
        display: inline-block;
    }
    .file-input-wrapper input[type=file] {
        position: absolute;
        left: 0;
        top: 0;
        opacity: 0;
        cursor: pointer;
    }
    .file-input-label {
        display: inline-block;
        padding: 6px 12px;
        background: #e9ecef;
        border: 1px solid #ced4da;
        border-radius: 4px;
        cursor: pointer;
    }
    .file-input-label:hover {
        background: #dee2e6;
    }
    .current-image-info {
        background: #f8f9fa;
        padding: 10px;
        border-radius: 4px;
        margin-top: 5px;
        font-size: 0.9em;
    }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <?php include '../includes/sidebar.php'; ?>

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Editar Producto</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="index.php">Productos</a></li>
                            <li class="breadcrumb-item active">Editar</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">Editar Producto</h3>
                            </div>
                            
                            <form action="" method="post" enctype="multipart/form-data">
                                <div class="card-body">
                                    <?php if (!empty($errors)): ?>
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            <?php foreach ($errors as $error): ?>
                                            <li><?php echo $error; ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="name">Nombre del Producto *</label>
                                                <input type="text" class="form-control" id="name" name="name" 
                                                       value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : htmlspecialchars($product['name']); ?>" 
                                                       required>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="category_id">Categoría *</label>
                                                <select class="form-control" id="category_id" name="category_id" required>
                                                    <option value="">Seleccionar categoría</option>
                                                    <?php foreach ($categories as $category): ?>
                                                    <option value="<?php echo $category['id']; ?>" 
                                                        <?php 
                                                        $selected = false;
                                                        if (isset($_POST['category_id'])) {
                                                            $selected = ($_POST['category_id'] == $category['id']);
                                                        } else {
                                                            $selected = ($product['category_id'] == $category['id']);
                                                        }
                                                        echo $selected ? 'selected' : ''; 
                                                        ?>>
                                                        <?php echo htmlspecialchars($category['name']); ?>
                                                    </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="description">Descripción Corta *</label>
                                        <textarea class="form-control" id="description" name="description" rows="3" required><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : htmlspecialchars($product['description']); ?></textarea>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="long_description">Descripción Larga (Opcional)</label>
                                        <textarea class="form-control" id="long_description" name="long_description" rows="5"><?php echo isset($_POST['long_description']) ? htmlspecialchars($_POST['long_description']) : htmlspecialchars($product['long_description']); ?></textarea>
                                        <small class="form-text text-muted">Puedes usar HTML para formatear el contenido</small>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="price">Precio ($) *</label>
                                                <input type="number" step="0.01" class="form-control" id="price" name="price" 
                                                       value="<?php echo isset($_POST['price']) ? htmlspecialchars($_POST['price']) : htmlspecialchars($product['price']); ?>" 
                                                       required>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="youtube_url">URL de YouTube (Opcional)</label>
                                                <input type="url" class="form-control" id="youtube_url" name="youtube_url" 
                                                       value="<?php echo isset($_POST['youtube_url']) ? htmlspecialchars($_POST['youtube_url']) : htmlspecialchars($product['youtube_url']); ?>" 
                                                       placeholder="https://www.youtube.com/watch?v=...">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Imagen Principal -->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="image_url">Imagen Principal *</label>
                                                <div class="file-input-wrapper">
                                                    <input type="file" class="form-control-file" id="image_url" name="image_url" 
                                                           accept="image/jpeg, image/png, image/gif, image/webp">
                                                    <label class="file-input-label" for="image_url">
                                                        <i class="fas fa-upload mr-2"></i>Seleccionar imagen
                                                    </label>
                                                </div>
                                                <small class="form-text text-muted">Formatos: JPG, PNG, GIF, WEBP. Máximo 2MB</small>
                                                <?php if (!empty($product['image_url'])): ?>
                                                <div class="current-image-info">
                                                    <strong>Imagen actual:</strong><br>
                                                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" class="image-preview" id="preview_image_url">
                                                    <div><?php echo basename($product['image_url']); ?></div>
                                                </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="image2_url">Imagen 2 (Opcional)</label>
                                                <div class="file-input-wrapper">
                                                    <input type="file" class="form-control-file" id="image2_url" name="image2_url" 
                                                           accept="image/jpeg, image/png, image/gif, image/webp">
                                                    <label class="file-input-label" for="image2_url">
                                                        <i class="fas fa-upload mr-2"></i>Seleccionar imagen
                                                    </label>
                                                </div>
                                                <small class="form-text text-muted">Formatos: JPG, PNG, GIF, WEBP. Máximo 2MB</small>
                                                <?php if (!empty($product['image2_url'])): ?>
                                                <div class="current-image-info">
                                                    <strong>Imagen actual:</strong><br>
                                                    <img src="<?php echo htmlspecialchars($product['image2_url']); ?>" class="image-preview" id="preview_image2_url">
                                                    <div><?php echo basename($product['image2_url']); ?></div>
                                                </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Imágenes Secundarias -->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="image3_url">Imagen 3 (Opcional)</label>
                                                <div class="file-input-wrapper">
                                                    <input type="file" class="form-control-file" id="image3_url" name="image3_url" 
                                                           accept="image/jpeg, image/png, image/gif, image/webp">
                                                    <label class="file-input-label" for="image3_url">
                                                        <i class="fas fa-upload mr-2"></i>Seleccionar imagen
                                                    </label>
                                                </div>
                                                <small class="form-text text-muted">Formatos: JPG, PNG, GIF, WEBP. Máximo 2MB</small>
                                                <?php if (!empty($product['image3_url'])): ?>
                                                <div class="current-image-info">
                                                    <strong>Imagen actual:</strong><br>
                                                    <img src="<?php echo htmlspecialchars($product['image3_url']); ?>" class="image-preview" id="preview_image3_url">
                                                    <div><?php echo basename($product['image3_url']); ?></div>
                                                </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="image4_url">Imagen 4 (Opcional)</label>
                                                <div class="file-input-wrapper">
                                                    <input type="file" class="form-control-file" id="image4_url" name="image4_url" 
                                                           accept="image/jpeg, image/png, image/gif, image/webp">
                                                    <label class="file-input-label" for="image4_url">
                                                        <i class="fas fa-upload mr-2"></i>Seleccionar imagen
                                                    </label>
                                                </div>
                                                <small class="form-text text-muted">Formatos: JPG, PNG, GIF, WEBP. Máximo 2MB</small>
                                                <?php if (!empty($product['image4_url'])): ?>
                                                <div class="current-image-info">
                                                    <strong>Imagen actual:</strong><br>
                                                    <img src="<?php echo htmlspecialchars($product['image4_url']); ?>" class="image-preview" id="preview_image4_url">
                                                    <div><?php echo basename($product['image4_url']); ?></div>
                                                </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save mr-2"></i> Actualizar Producto
                                    </button>
                                    <a href="index.php" class="btn btn-default">Cancelar</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script>
    $(function () {
        // Función para mostrar previsualización de imágenes al seleccionar archivo
        function setupImagePreview(inputId, previewId) {
            $(inputId).on('change', function() {
                var file = this.files[0];
                if (file) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $(previewId).attr('src', e.target.result).show();
                    }
                    reader.readAsDataURL(file);
                }
            });
        }
        
        // Configurar previsualización para todas las imágenes
        setupImagePreview('#image_url', '#preview_image_url');
        setupImagePreview('#image2_url', '#preview_image2_url');
        setupImagePreview('#image3_url', '#preview_image3_url');
        setupImagePreview('#image4_url', '#preview_image4_url');
        
        // Mostrar nombre del archivo seleccionado
        $('input[type="file"]').on('change', function() {
            var fileName = $(this).val().split('\\').pop();
            if (fileName) {
                $(this).next('.file-input-label').html('<i class="fas fa-check mr-2"></i>' + fileName);
            }
        });
    });
    </script>
</div>
</body>
</html>