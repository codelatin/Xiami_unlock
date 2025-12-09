<?php
session_start();

// Verificar si el usuario está logueado
function isLoggedIn() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

// Redirigir si no está logueado
function requireAuth() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

// Redirigir si ya está logueado
function redirectIfLoggedIn() {
    if (isLoggedIn()) {
        header('Location: dashboard.php');
        exit();
    }
}

// Obtener información del admin logueado
function getAdminInfo() {
    global $pdo;
    
    if (isLoggedIn() && isset($_SESSION['admin_id'])) {
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
        $stmt->execute([$_SESSION['admin_id']]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    return null;
}
?>