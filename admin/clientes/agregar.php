<?php
require_once '../../includes/config.php';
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
    
    try {
        $pdo->beginTransaction();
        
        // Crear usuario
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO usuarios 
                              (nombre, email, password, telefono, cedula, direccion, rol) 
                              VALUES (?, ?, ?, ?, ?, ?, 'cliente')");
        $stmt->execute([$nombre, $email, $hashed_password, $telefono, $cedula, $direccion]);
        $usuario_id = $pdo->lastInsertId();
        
        // Crear cliente
        $stmt = $pdo->prepare("INSERT INTO clientes (usuario_id) VALUES (?)");
        $stmt->execute([$usuario_id]);
        
        $pdo->commit();
        
        $_SESSION['success'] = "Cliente registrado correctamente";
        redirect('listar.php');
    } catch (PDOException $e) {
        $pdo->rollBack();
        $error = "Error al registrar el cliente: " . $e->getMessage();
    }
}
?>

<?php include '../../includes/header.php'; ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Agregar Nuevo Cliente</h1>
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
                
                <button type="submit" class="btn btn-primary">Registrar Cliente</button>
                <a href="listar.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</main>

<?php include '../../includes/footer.php'; ?>