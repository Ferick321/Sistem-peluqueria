<?php
require_once '../../includes/config.php';
checkAuth();
checkRole(['admin']);

$error = '';

// Obtener productos para el select
$productos = $pdo->query("SELECT id, producto, cantidad FROM inventario ORDER BY producto")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $producto_id = (int)$_POST['producto_id'];
    $cantidad = (float)$_POST['cantidad'];
    $motivo = trim($_POST['motivo']);
    
    try {
        // Verificar stock disponible
        $stmt = $pdo->prepare("SELECT cantidad FROM inventario WHERE id = ?");
        $stmt->execute([$producto_id]);
        $stock = $stmt->fetchColumn();
        
        if ($stock < $cantidad) {
            throw new Exception("No hay suficiente stock disponible");
        }
        
        $pdo->beginTransaction();
        
        // Registrar movimiento de inventario
        $stmt = $pdo->prepare("INSERT INTO movimientos_inventario 
                              (producto_id, tipo, cantidad, motivo, usuario_id) 
                              VALUES (?, 'salida', ?, ?, ?)");
        $stmt->execute([$producto_id, $cantidad, $motivo, $_SESSION['usuario_id']]);
        
        // Actualizar stock en inventario
        $stmt = $pdo->prepare("UPDATE inventario SET cantidad = cantidad - ? WHERE id = ?");
        $stmt->execute([$cantidad, $producto_id]);
        
        $pdo->commit();
        
        $_SESSION['success'] = "Salida de inventario registrada correctamente";
        redirect('gestion.php');
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Error al registrar la salida: " . $e->getMessage();
    }
}
?>

<?php include '../../includes/header.php'; ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Registrar Salida de Inventario</h1>
    </div>
    
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    
    <div class="card">
        <div class="card-body">
            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="producto_id" class="form-label">Producto</label>
                        <select class="form-select" id="producto_id" name="producto_id" required>
                            <option value="">Seleccionar producto...</option>
                            <?php foreach ($productos as $producto): ?>
                                <option value="<?= $producto['id'] ?>" data-stock="<?= $producto['cantidad'] ?>">
                                    <?= htmlspecialchars($producto['producto']) ?> (Stock: <?= $producto['cantidad'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="cantidad" class="form-label">Cantidad</label>
                        <input type="number" step="0.01" class="form-control" id="cantidad" name="cantidad" required>
                        <small class="text-muted" id="stock-disponible"></small>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="motivo" class="form-label">Motivo/Descripción</label>
                    <input type="text" class="form-control" id="motivo" name="motivo" required>
                </div>
                
                <button type="submit" class="btn btn-danger">Registrar Salida</button>
                <a href="gestion.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</main>

<script>
document.getElementById('producto_id').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const stock = selectedOption.getAttribute('data-stock');
    document.getElementById('stock-disponible').textContent = `Stock disponible: ${stock}`;
});
</script>

<?php include '../../includes/footer.php'; ?>