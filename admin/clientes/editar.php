<?php
require_once '../../includes/config.php';
checkAuth();
checkRole(['admin']);

$cliente_id = $_GET['id'] ?? null;
if (!$cliente_id) {
    $_SESSION['error'] = "Cliente no especificado";
    redirect('listar.php');
}

// Obtener información del cliente
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ? AND rol = 'cliente'");
$stmt->execute([$cliente_id]);
$cliente = $stmt->fetch();

if (!$cliente) {
    $_SESSION['error'] = "Cliente no encontrado";
    redirect('listar.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);
    $cedula = trim($_POST['cedula']);
    $direccion = trim($_POST['direccion']);
    $activo = isset($_POST['activo']) ? 1 : 0;
    
    try {
        // Verificar si el email ya existe en otro usuario
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
        $stmt->execute([$email, $cliente_id]);
        if ($stmt->fetch()) {
            throw new Exception("El correo electrónico ya está registrado para otro usuario");
        }
        
        // Verificar si la cédula ya existe en otro usuario
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE cedula = ? AND id != ?");
        $stmt->execute([$cedula, $cliente_id]);
        if ($stmt->fetch()) {
            throw new Exception("La cédula ya está registrada para otro usuario");
        }
        
        // Actualizar cliente
        $stmt = $pdo->prepare("UPDATE usuarios 
                              SET nombre = ?, email = ?, telefono = ?, cedula = ?, direccion = ?, activo = ?
                              WHERE id = ?");
        $stmt->execute([$nombre, $email, $telefono, $cedula, $direccion, $activo, $cliente_id]);
        
        $_SESSION['success'] = "Cliente actualizado correctamente";
        redirect('listar.php');
    } catch (Exception $e) {
        $error = "Error al actualizar el cliente: " . $e->getMessage();
    }
}
?>

<?php include '../../includes/header.php'; ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Editar Cliente</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="listar.php" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>
    
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    
    <div class="card">
        <div class="card-body">
            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nombre" class="form-label">Nombre Completo</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" 
                               value="<?= htmlspecialchars($cliente['nombre']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Correo Electrónico</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?= htmlspecialchars($cliente['email']) ?>" required>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="text" class="form-control" id="telefono" name="telefono" 
                               value="<?= htmlspecialchars($cliente['telefono']) ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="cedula" class="form-label">Cédula</label>
                        <input type="text" class="form-control" id="cedula" name="cedula" 
                               value="<?= htmlspecialchars($cliente['cedula']) ?>">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="direccion" class="form-label">Dirección</label>
                    <input type="text" class="form-control" id="direccion" name="direccion" 
                           value="<?= htmlspecialchars($cliente['direccion']) ?>">
                </div>
                
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="activo" name="activo" 
                           <?= $cliente['activo'] ? 'checked' : '' ?>>
                    <label class="form-check-label" for="activo">Activo</label>
                </div>
                
                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                <a href="listar.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</main>

<?php include '../../includes/footer.php'; ?>