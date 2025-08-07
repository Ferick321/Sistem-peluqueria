<?php
require_once 'config.php';

// Verificar si el usuario ya está logueado
if (isset($_SESSION['usuario_id'])) {
    if ($_SESSION['rol'] == 'admin') {
        redirect('admin/dashboard.php');
    } elseif ($_SESSION['rol'] == 'empleado') {
        redirect('empleado/dashboard.php');
    } else {
        redirect('cliente/perfil.php');
    }
}

// Procesar formulario de login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    
    try {
        $stmt = $pdo->prepare("SELECT id, nombre, password, rol FROM usuarios WHERE email = ? AND activo = 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['nombre'] = $user['nombre'];
            $_SESSION['rol'] = $user['rol'];
            
            if ($user['rol'] == 'admin') {
                redirect('admin/dashboard.php');
            } elseif ($user['rol'] == 'empleado') {
                redirect('empleado/dashboard.php');
            } else {
                redirect('cliente/perfil.php');
            }
        } else {
            $_SESSION['error'] = "Credenciales incorrectas";
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error al iniciar sesión: " . $e->getMessage();
    }
}
?>