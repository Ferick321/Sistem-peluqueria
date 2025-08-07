<?php
require_once '../../includes/config.php';
checkAuth();
checkRole(['admin']);

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $producto = trim($_POST['producto']);
    $descripcion = trim($_POST['descripcion']);
    $cantidad = (float)$_POST['cantidad'];
    $unidad_medida = trim($_POST['unidad_medida']);
    $precio_unitario = !empty($_POST['precio_unitario']) ? (float)$_POST['precio_unitario'] : null;
    $stock_minimo = !empty($_POST['stock_minimo']) ? (float)$_POST['stock_minimo'] : 0;
    $proveedor = trim($_POST['proveedor']);
    
    try {
        $stmt = $pdo->prepare("INSERT INTO inventario 
                              (producto, descripcion, cantidad, unidad_medida, precio_unitario, stock_minimo, proveedor) 
                              VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$producto, $descripcion, $cantidad, $unidad_medida, $precio_unitario, $stock_minimo, $proveedor]);
        
        $_SESSION['success'] = "Producto agregado correctamente al inventario";
        redirect('gestion.php');
    } catch (PDOException $e) {
        $error = "Error al agregar el producto: " . $e->getMessage();
    }
}
?>

<?php include '../../includes/header.php'; ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Agregar Producto al Inventario</h1>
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
                        <input type="text" class="form-control" id="producto" name="producto" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <input type="text" class="form-control" id="descripcion" name="descripcion">
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label for="cantidad" class="form-label">Cantidad</label>
                        <input type="number" step="0.01" class="form-control" id="cantidad" name="cantidad" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="unidad_medida" class="form-label">Unidad de Medida</label>
                        <input type="text" class="form-control" id="unidad_medida" name="unidad_medida" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="precio_unitario" class="form-label">Precio Unitario</label>
                        <input type="number" step="0.01" class="form-control" id="precio_unitario" name="precio_unitario">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="stock_minimo" class="form-label">Stock Mínimo</label>
                        <input type="number" step="0.01" class="form-control" id="stock_minimo" name="stock_minimo" value="0">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="proveedor" class="form-label">Proveedor</label>
                    <input type="text" class="form-control" id="proveedor" name="proveedor">
                </div>
                
                <button type="submit" class="btn btn-primary">Guardar Producto</button>
                <a href="gestion.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</main>

<?php include '../../includes/footer.php'; ?>