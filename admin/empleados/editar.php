<?php
require_once '../../includes/config.php';
checkAuth();
checkRole(['admin']);

$empleado_id = $_GET['id'] ?? null;
if (!$empleado_id) {
    $_SESSION['error'] = "Empleado no especificado";
    redirect('listar.php');
}

// Obtener información del empleado
$stmt = $pdo->prepare("SELECT u.*, e.fecha_contratacion, e.salario_base, e.especialidad 
                      FROM usuarios u
                      JOIN empleados e ON u.id = e.usuario_id
                      WHERE u.id = ? AND u.rol = 'empleado'");
$stmt->execute([$empleado_id]);
$empleado = $stmt->fetch();

if (!$empleado) {
    $_SESSION['error'] = "Empleado no encontrado";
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
    $fecha_contratacion = trim($_POST['fecha_contratacion']);
    $salario_base = (float)$_POST['salario_base'];
    $especialidad = trim($_POST['especialidad']);
    
    // Verificar si se cambió la contraseña
    $password = trim($_POST['password']);
    $password_sql = '';
    $params = [$nombre, $email, $telefono, $cedula, $direccion, $activo, $empleado_id];
    
    if (!empty($password)) {
        $password_sql = ', password = ?';
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $params = [$nombre, $email, $telefono, $cedula, $direccion, $activo, $hashed_password, $empleado_id];
    }
    
    try {
        $pdo->beginTransaction();
        
        // Actualizar usuario
        $stmt = $pdo->prepare("UPDATE usuarios SET 
                              nombre = ?, email = ?, telefono = ?, cedula = ?, 
                              direccion = ?, activo = ? $password_sql 
                              WHERE id = ?");
        $stmt->execute($params);
        
        // Actualizar empleado
        $stmt = $pdo->prepare("UPDATE empleados SET 
                              fecha_contratacion = ?, salario_base = ?, especialidad = ? 
                              WHERE usuario_id = ?");
        $stmt->execute([$fecha_contratacion, $salario_base, $especialidad, $empleado_id]);
        
        $pdo->commit();
        
        $_SESSION['success'] = "Empleado actualizado correctamente";
        redirect('listar.php');
    } catch (PDOException $e) {
        $pdo->rollBack();
        $error = "Error al actualizar el empleado: " . $e->getMessage();
    }
}
?>

<?php include '../../includes/header.php'; ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Editar Empleado: <?= htmlspecialchars($empleado['nombre']) ?></h1>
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
                        <input type="text" class="form-control" id="nombre" name="nombre" value="<?= htmlspecialchars($empleado['nombre']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Correo Electrónico</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($empleado['email']) ?>" required>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label">Nueva Contraseña (dejar en blanco para no cambiar)</label>
                        <input type="password" class="form-control" id="password" name="password">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="text" class="form-control" id="telefono" name="telefono" value="<?= htmlspecialchars($empleado['telefono']) ?>">
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="cedula" class="form-label">Cédula</label>
                        <input type="text" class="form-control" id="cedula" name="cedula" value="<?= htmlspecialchars($empleado['cedula']) ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="direccion" class="form-label">Dirección</label>
                        <input type="text" class="form-control" id="direccion" name="direccion" value="<?= htmlspecialchars($empleado['direccion']) ?>">
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="fecha_contratacion" class="form-label">Fecha de Contratación</label>
                        <input type="date" class="form-control" id="fecha_contratacion" name="fecha_contratacion" value="<?= htmlspecialchars($empleado['fecha_contratacion']) ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="salario_base" class="form-label">Salario Base</label>
                        <input type="number" step="0.01" class="form-control" id="salario_base" name="salario_base" value="<?= htmlspecialchars($empleado['salario_base']) ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="especialidad" class="form-label">Especialidad</label>
                        <input type="text" class="form-control" id="especialidad" name="especialidad" value="<?= htmlspecialchars($empleado['especialidad']) ?>">
                    </div>
                </div>
                
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="activo" name="activo" <?= $empleado['activo'] ? 'checked' : '' ?>>
                    <label class="form-check-label" for="activo">Activo</label>
                </div>
                
                <button type="submit" class="btn btn-primary">Actualizar Empleado</button>
                <a href="listar.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</main>

<?php include '../../includes/footer.php'; ?>