<?php
require_once '../../includes/config.php';
checkAuth();
checkRole(['empleado']);

$error = '';
$success = '';

// Obtener lista de clientes
$clientes = $pdo->query("SELECT id, nombre FROM usuarios WHERE rol = 'cliente' ORDER BY nombre")->fetchAll();

// Obtener lista de servicios
$servicios = $pdo->query("SELECT id, nombre, precio FROM servicios WHERE activo = 1 ORDER BY nombre")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cliente_id = (int)$_POST['cliente_id'];
    $servicio_id = (int)$_POST['servicio_id'];
    $precio = (float)$_POST['precio'];
    $notas = trim($_POST['notas']);
    
    try {
        $pdo->beginTransaction();
        
        // Registrar el servicio
        $stmt = $pdo->prepare("INSERT INTO servicios_realizados 
                              (cliente_id, empleado_id, servicio_id, precio, notas) 
                              VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$cliente_id, $_SESSION['usuario_id'], $servicio_id, $precio, $notas]);
        
        // Registrar la transacción de ingreso
        $stmt = $pdo->prepare("INSERT INTO transacciones 
                              (tipo, monto, categoria, descripcion, usuario_id) 
                              VALUES ('ingreso', ?, 'servicio', ?, ?)");
        $stmt->execute([$precio, "Servicio realizado", $_SESSION['usuario_id']]);
        
        $pdo->commit();
        
        $_SESSION['success'] = "Servicio registrado correctamente";
        redirect('../dashboard.php');
    } catch (PDOException $e) {
        $pdo->rollBack();
        $error = "Error al registrar el servicio: " . $e->getMessage();
    }
}
?>

<?php include '../../includes/header.php'; ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Registrar Nuevo Servicio</h1>
    </div>
    
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    
    <div class="card">
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label for="cliente_id" class="form-label">Cliente</label>
                    <select class="form-select" id="cliente_id" name="cliente_id" required>
                        <option value="">Seleccionar cliente...</option>
                        <?php foreach ($clientes as $cliente): ?>
                            <option value="<?= $cliente['id'] ?>"><?= htmlspecialchars($cliente['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="servicio_id" class="form-label">Servicio</label>
                    <select class="form-select" id="servicio_id" name="servicio_id" required>
                        <option value="">Seleccionar servicio...</option>
                        <?php foreach ($servicios as $servicio): ?>
                            <option value="<?= $servicio['id'] ?>" data-precio="<?= $servicio['precio'] ?>">
                                <?= htmlspecialchars($servicio['nombre']) ?> - $<?= number_format($servicio['precio'], 2) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="precio" class="form-label">Precio</label>
                    <input type="number" step="0.01" class="form-control" id="precio" name="precio" required>
                </div>
                <div class="mb-3">
                    <label for="notas" class="form-label">Notas</label>
                    <textarea class="form-control" id="notas" name="notas" rows="3"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Registrar Servicio</button>
                <a href="../dashboard.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</main>

<script>
document.getElementById('servicio_id').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const precio = selectedOption.getAttribute('data-precio');
    document.getElementById('precio').value = precio || '';
});
</script>

<?php include '../../includes/footer.php'; ?>