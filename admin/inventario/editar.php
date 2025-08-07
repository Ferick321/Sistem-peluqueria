<?php
require_once '../../includes/config.php';
checkAuth();
checkRole(['admin']);

// Obtener el ID del producto a editar
$id = $_GET['id'] ?? null;
if (!$id) {
    $_SESSION['error'] = "Producto no especificado";
    redirect('gestion.php');
}

// Obtener información del producto
$stmt = $pdo->prepare("SELECT * FROM inventario WHERE id = ?");
$stmt->execute([$id]);
$producto = $stmt->fetch();

if (!$producto) {
    $_SESSION['error'] = "Producto no encontrado";
    redirect('gestion.php');
}

$error = '';

// Procesar formulario de edición
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $producto_nombre = trim($_POST['producto']);
    $descripcion = trim($_POST['descripcion']);
    $unidad_medida = trim($_POST['unidad_medida']);
    $precio_unitario = !empty($_POST['precio_unitario']) ? (float)$_POST['precio_unitario'] : null;
    $stock_minimo = !empty($_POST['stock_minimo']) ? (float)$_POST['stock_minimo'] : 0;
    $proveedor = trim($_POST['proveedor']);
    
    try {
        $stmt = $pdo->prepare("UPDATE inventario SET 
                              producto = ?, 
                              descripcion = ?, 
                              unidad_medida = ?, 
                              precio_unitario = ?, 
                              stock_minimo = ?, 
                              proveedor = ?
                              WHERE id = ?");
        $stmt->execute([
            $producto_nombre, 
            $descripcion, 
            $unidad_medida, 
            $precio_unitario, 
            $stock_minimo, 
            $proveedor, 
            $id
        ]);
        
        $_SESSION['success'] = "Producto actualizado correctamente";
        redirect('gestion.php');
    } catch (PDOException $e) {
        $error = "Error al actualizar el producto: " . $e->getMessage();
    }
}
?>

<?php include '../../includes/header.php'; ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Editar Producto: <?= htmlspecialchars($producto['producto']) ?></h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="gestion.php" class="btn btn-sm btn-outline-secondary">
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
                        <label for="producto" class="form-label">Producto</label>
                        <input type="text" class="form-control" id="producto" name="producto" 
                               value="<?= htmlspecialchars($producto['producto']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <input type="text" class="form-control" id="descripcion" name="descripcion" 
                               value="<?= htmlspecialchars($producto['descripcion']) ?>">
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="unidad_medida" class="form-label">Unidad de Medida</label>
                        <input type="text" class="form-control" id="unidad_medida" name="unidad_medida" 
                               value="<?= htmlspecialchars($producto['unidad_medida']) ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="precio_unitario" class="form-label">Precio Unitario</label>
                        <input type="number" step="0.01" class="form-control" id="precio_unitario" name="precio_unitario" 
                               value="<?= $producto['precio_unitario'] ?>">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="stock_minimo" class="form-label">Stock Mínimo</label>
                        <input type="number" step="0.01" class="form-control" id="stock_minimo" name="stock_minimo" 
                               value="<?= $producto['stock_minimo'] ?>">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="proveedor" class="form-label">Proveedor</label>
                    <input type="text" class="form-control" id="proveedor" name="proveedor" 
                           value="<?= htmlspecialchars($producto['proveedor']) ?>">
                </div>
                
                <div class="alert alert-info">
                    <strong>Cantidad actual:</strong> <?= $producto['cantidad'] ?>
                    <br>
                    <small>Para modificar la cantidad, registre una entrada o salida en las secciones correspondientes.</small>
                </div>
                
                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                <a href="gestion.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</main>

<?php include '../../includes/footer.php'; ?>