<?php
session_start();

// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'peluqueria_belleza');

// Conexión a la base de datos
try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// Configuración del sistema
define('SITE_NAME', 'Peluquería y Belleza');
define('SITE_URL', 'http://localhost/peluqueria');
date_default_timezone_set('America/Guayaquil');

// Función para redireccionar
function redirect($url) {
    header("Location: $url");
    exit();
}

// Función para verificar sesión
function checkAuth() {
    if (!isset($_SESSION['usuario_id'])) {
        redirect('login.php');
    }
}

// Función para verificar rol
function checkRole($rolesPermitidos) {
    if (!in_array($_SESSION['rol'], $rolesPermitidos)) {
        $_SESSION['error'] = "No tienes permiso para acceder a esta sección";
        redirect('dashboard.php');
    }
}
?>