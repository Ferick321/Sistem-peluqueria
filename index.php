<?php
require_once 'includes/config.php';

if (isset($_SESSION['usuario_id'])) {
    if ($_SESSION['rol'] == 'admin') {
        redirect('admin/dashboard.php');
    } elseif ($_SESSION['rol'] == 'empleado') {
        redirect('empleado/dashboard.php');
    } else {
        redirect('cliente/perfil.php');
    }
} else {
    redirect('login.php');
}
?>