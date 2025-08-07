<?php
require_once '../includes/config.php';
checkAuth();
checkRole(['admin']);

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $telefono = trim($_POST['telefono']);
    $cedula = trim($_POST['cedula']);
    $direccion = trim($_POST['direccion']);
    $fecha_contratacion = trim($_POST['fecha_contratacion']);
    $salario_base = (float)$_POST['salario_base'];
    $especialidad = trim($_POST['especialidad']);
    
    try {
        $pdo->beginTransaction();
        
        // Crear usuario
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO usuarios 
                              (nombre, email, password, telefono, cedula, direccion, rol) 
                              VALUES (?, ?, ?, ?, ?, ?, 'empleado')");
        $stmt->execute([$nombre, $email, $hashed_password, $telefono, $cedula, $direccion]);
        $usuario_id = $pdo->lastInsertId();
        
        // Crear empleado
        $stmt = $pdo->prepare("INSERT INTO empleados 
                              (usuario_id, fecha_contratacion, salario_base, especialidad) 
                              VALUES (?, ?, ?, ?)");
        $stmt->execute([$usuario_id, $fecha_contratacion, $salario_base, $especialidad]);
        
        $pdo->commit();
        
        $_SESSION['success'] = "Empleado registrado correctamente";
        redirect('listar.php');
    } catch (PDOException $e) {
        $pdo->rollBack();
        $error = "Error al registrar el empleado: " . $e->getMessage();
    }
}
?>

<?php include '../includes/header.php'; ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Agregar Nuevo Empleado</h1>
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
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Correo Electrónico</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="text" class="form-control" id="telefono" name="telefono">
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="cedula" class="form-label">Cédula</label>
                        <input type="text" class="form-control" id="cedula" name="cedula">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="direccion" class="form-label">Dirección</label>
                        <input type="text" class="form-control" id="direccion" name="direccion">
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="fecha_contratacion" class="form-label">Fecha de Contratación</label>
                        <input type="date" class="form-control" id="fecha_contratacion" name="fecha_contratacion" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="salario_base" class="form-label">Salario Base</label>
                        <input type="number" step="0.01" class="form-control" id="salario_base" name="salario_base" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="especialidad" class="form-label">Especialidad</label>
                        <input type="text" class="form-control" id="especialidad" name="especialidad">
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">Registrar Empleado</button>
                <a href="listar.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</main>

<script>
document.getElementById('fecha_contratacion').valueAsDate = new Date();
</script>

<?php include '../includes/footer.php'; ?>