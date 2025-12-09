<?php
require_once '../../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAuth();

$error = '';
$success = '';
$file_data = [];

// Obtener datos del archivo a editar
if (isset($_GET['id'])) {
    $file_id = intval($_GET['id']);
    $stmt = $pdo->prepare("SELECT * FROM downloads WHERE id = ?");
    $stmt->execute([$file_id]);
    $file_data = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$file_data) {
        $_SESSION['error_message'] = 'Archivo no encontrado';
        header('Location: downloads.php');
        exit();
    }
} else {
    $_SESSION['error_message'] = 'ID de archivo no especificado';
    header('Location: downloads.php');
    exit();
}

// Procesar el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category = trim($_POST['category']);
    $is_public = isset($_POST['is_public']) ? 1 : 0;
    
    // Validaciones
    if (empty($title)) {
        $error = 'El título es obligatorio';
    } elseif (empty($category)) {
        $error = 'La categoría es obligatoria';
    } else {
        try {
            // Procesar archivo subido si se proporcionó uno nuevo
            $file_name = $file_data['file_name'];
            $file_url = $file_data['file_url'];
            $file_size = $file_data['file_size'];
            
            if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = '../../uploads/files/';
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $file_name = basename($_FILES['file']['name']);
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                $new_file_name = uniqid() . '.' . $file_ext;
                $target_file = $upload_dir . $new_file_name;
                
                // Validar tipo de archivo
                $allowed_extensions = ['exe', 'msi', 'dmg', 'pkg', 'zip', 'rar', '7z', 'pdf', 'txt', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'gif'];
                if (!in_array($file_ext, $allowed_extensions)) {
                    throw new Exception('Tipo de archivo no permitido. Formatos permitidos: ' . implode(', ', $allowed_extensions));
                }
                
                // Validar tamaño (máximo 100MB)
                if ($_FILES['file']['size'] > 100 * 1024 * 1024) {
                    throw new Exception('El archivo es demasiado grande (máximo 100MB)');
                }
                
                if (move_uploaded_file($_FILES['file']['tmp_name'], $target_file)) {
                    // Eliminar archivo anterior si existe
                    if (file_exists($file_data['file_url'])) {
                        unlink($file_data['file_url']);
                    }
                    
                    $file_url = $target_file;
                    $file_size = $_FILES['file']['size'];
                } else {
                    throw new Exception('Error al subir el archivo');
                }
            }
            
            // Actualizar en la base de datos
            $stmt = $pdo->prepare("UPDATE downloads SET title = ?, description = ?, file_name = ?, file_url = ?, file_size = ?, category = ?, is_public = ? WHERE id = ?");
            $stmt->execute([
                $title, 
                $description, 
                $file_name, 
                $file_url, 
                $file_size, 
                $category, 
                $is_public,
                $file_id
            ]);
            
            $_SESSION['success_message'] = 'Archivo actualizado correctamente';
            header('Location: downloads.php');
            exit();
            
        } catch (Exception $e) {
            $error = $e->getMessage();
        }
    }
    
    // Mantener los datos del formulario en caso de error
    $file_data = array_merge($file_data, [
        'title' => $title,
        'description' => $description,
        'category' => $category,
        'is_public' => $is_public
    ]);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar Archivo - GD solutions Admin</title>
    
    <?php include '../includes/header.php'; ?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <?php include '../includes/sidebar.php'; ?>

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Editar Archivo</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="downloads.php">Archivos</a></li>
                            <li class="breadcrumb-item active">Editar</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8 mx-auto">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">Información del Archivo</h3>
                            </div>
                            
                            <form method="POST" enctype="multipart/form-data">
                                <div class="card-body">
                                    <?php if ($error): ?>
                                    <div class="alert alert-danger">
                                        <?php echo $error; ?>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <div class="form-group">
                                        <label for="title">Título *</label>
                                        <input type="text" class="form-control" id="title" name="title" 
                                               value="<?php echo htmlspecialchars($file_data['title']); ?>" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="description">Descripción</label>
                                        <textarea class="form-control" id="description" name="description" 
                                                  rows="3"><?php echo htmlspecialchars($file_data['description']); ?></textarea>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="category">Categoría *</label>
                                        <select class="form-control" id="category" name="category" required>
                                            <option value="">Seleccionar categoría</option>
                                            <option value="iRemove" <?php echo $file_data['category'] == 'iRemove' ? 'selected' : ''; ?>>iRemove</option>
                                            <option value="Software" <?php echo $file_data['category'] == 'Software' ? 'selected' : ''; ?>>Software</option>
                                            <option value="Drivers" <?php echo $file_data['category'] == 'Drivers' ? 'selected' : ''; ?>>Drivers</option>
                                            <option value="Manuales" <?php echo $file_data['category'] == 'Manuales' ? 'selected' : ''; ?>>Manuales</option>
                                            <option value="Utilidades" <?php echo $file_data['category'] == 'Utilidades' ? 'selected' : ''; ?>>Utilidades</option>
                                            <option value="Otros" <?php echo $file_data['category'] == 'Otros' ? 'selected' : ''; ?>>Otros</option>
                                        </select>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="file">Nuevo Archivo (opcional)</label>
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" id="file" name="file">
                                            <label class="custom-file-label" for="file">Seleccionar nuevo archivo...</label>
                                        </div>
                                        <small class="form-text text-muted">
                                            Dejar en blanco para mantener el archivo actual: 
                                            <strong><?php echo htmlspecialchars($file_data['file_name']); ?></strong>
                                            (<?php echo formatFileSize($file_data['file_size']); ?>)
                                        </small>
                                        <small class="form-text text-muted">
                                            Formatos permitidos: EXE, MSI, DMG, PKG, ZIP, RAR, 7Z, PDF, TXT, DOC, DOCX, JPG, JPEG, PNG, GIF. Máximo 100MB.
                                        </small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="is_public" name="is_public" 
                                                   value="1" <?php echo $file_data['is_public'] ? 'checked' : ''; ?>>
                                            <label class="custom-control-label" for="is_public">Visible al público</label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save mr-2"></i>
                                        Actualizar Archivo
                                    </button>
                                    <a href="downloads.php" class="btn btn-secondary">Cancelar</a>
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
        // Mostrar nombre del archivo seleccionado
        $('.custom-file-input').on('change', function() {
            let fileName = $(this).val().split('\\').pop();
            $(this).next('.custom-file-label').addClass("selected").html(fileName);
        });
    });
    </script>
</div>
</body>
</html>