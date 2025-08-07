<?php
require_once '../includes/config.php';
checkAuth();
checkRole(['empleado']);

// Obtener información del empleado
$stmt = $pdo->prepare("SELECT u.*, e.fecha_contratacion, e.salario_base, e.especialidad
                      FROM usuarios u
                      JOIN empleados e ON u.id = e.usuario_id
                      WHERE u.id = ?");
$stmt->execute([$_SESSION['usuario_id']]);
$empleado = $stmt->fetch();

if (!$empleado) {
    $_SESSION['error'] = "Empleado no encontrado";
    redirect('../logout.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre']);
    $telefono = trim($_POST['telefono']);
    $direccion = trim($_POST['direccion']);
    $especialidad = trim($_POST['especialidad']);
    
    try {
        $pdo->beginTransaction();
        
        // Actualizar datos de usuario
        $stmt = $pdo->prepare("UPDATE usuarios SET nombre = ?, telefono = ?, direccion = ? WHERE id = ?");
        $stmt->execute([$nombre, $telefono, $direccion, $_SESSION['usuario_id']]);
        
        // Actualizar datos de empleado
        $stmt = $pdo->prepare("UPDATE empleados SET especialidad = ? WHERE usuario_id = ?");
        $stmt->execute([$especialidad, $_SESSION['usuario_id']]);
        
        $pdo->commit();
        
        $_SESSION['nombre'] = $nombre;
        $success = "Perfil actualizado correctamente";
        $empleado = array_merge($empleado, [
            'nombre' => $nombre,
            'telefono' => $telefono,
            'direccion' => $direccion,
            'especialidad' => $especialidad
        ]);
    } catch (PDOException $e) {
        $pdo->rollBack();
        $error = "Error al actualizar el perfil: " . $e->getMessage();
    }
}
?>

<?php include '../includes/header.php'; ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Mi Perfil</h1>
    </div>
    
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>
    
    <div class="card mb-4">
        <div class="card-body">
            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nombre" class="form-label">Nombre Completo</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" value="<?= htmlspecialchars($empleado['nombre']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Correo Electrónico</label>
                        <input type="email" class="form-control" id="email" value="<?= htmlspecialchars($empleado['email']) ?>" disabled>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="text" class="form-control" id="telefono" name="telefono" value="<?= htmlspecialchars($empleado['telefono']) ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="cedula" class="form-label">Cédula</label>
                        <input type="text" class="form-control" id="cedula" value="<?= htmlspecialchars($empleado['cedula']) ?>" disabled>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="direccion" class="form-label">Dirección</label>
                    <input type="text" class="form-control" id="direccion" name="direccion" value="<?= htmlspecialchars($empleado['direccion']) ?>">
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="fecha_contratacion" class="form-label">Fecha de Contratación</label>
                        <input type="text" class="form-control" value="<?= formatDate($empleado['fecha_contratacion']) ?>" disabled>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="salario_base" class="form-label">Salario Base</label>
                        <input type="text" class="form-control" value="<?= formatCurrency($empleado['salario_base']) ?>" disabled>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="especialidad" class="form-label">Especialidad</label>
                    <input type="text" class="form-control" id="especialidad" name="especialidad" value="<?= htmlspecialchars($empleado['especialidad']) ?>">
                </div>
                
                <button type="submit" class="btn btn-primary">Actualizar Perfil</button>
            </form>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>