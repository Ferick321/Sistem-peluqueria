<?php
require_once 'config.php';
checkAuth();
checkRole(['admin']);

header('Content-Type: application/json');

// Verificar que se hayan recibido los parámetros necesarios
if (!isset($_GET['id']) || !isset($_GET['estado'])) {
    echo json_encode(['success' => false, 'error' => 'Parámetros incorrectos']);
    exit;
}

$usuario_id = (int)$_GET['id'];
$nuevo_estado = (int)$_GET['estado'] ? 1 : 0;

try {
    // Verificar que el usuario existe y no es el admin actual
    $stmt = $pdo->prepare("SELECT id, rol FROM usuarios WHERE id = ?");
    $stmt->execute([$usuario_id]);
    $usuario = $stmt->fetch();

    if (!$usuario) {
        echo json_encode(['success' => false, 'error' => 'Usuario no encontrado']);
        exit;
    }

    if ($usuario['id'] == $_SESSION['usuario_id']) {
        echo json_encode(['success' => false, 'error' => 'No puedes modificar tu propio estado']);
        exit;
    }

    // Actualizar el estado del usuario
    $stmt = $pdo->prepare("UPDATE usuarios SET activo = ? WHERE id = ?");
    $stmt->execute([$nuevo_estado, $usuario_id]);

    // Determinar el mensaje según el rol
    $mensaje = $nuevo_estado ? "activado" : "desactivado";
    $rol = $usuario['rol'] == 'empleado' ? 'Empleado' : 'Cliente';
    
    echo json_encode([
        'success' => true,
        'message' => "$rol $mensaje correctamente"
    ]);

} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'error' => "Error al actualizar el estado del usuario: " . $e->getMessage()
    ]);
}
?>