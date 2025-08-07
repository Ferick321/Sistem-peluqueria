<?php
require_once '../../includes/config.php';
checkAuth();
checkRole(['admin']);

$error = '';

// Obtener clientes para el select (si aplica)
$clientes = $pdo->query("SELECT id, nombre FROM usuarios WHERE rol = 'cliente' ORDER BY nombre")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $monto = (float)$_POST['monto'];
    $categoria = trim($_POST['categoria']);
    $descripcion = trim($_POST['descripcion']);
    $cliente_id = !empty($_POST['cliente_id']) ? (int)$_POST['cliente_id'] : null;
    
    // Manejo de archivo
    $comprobante = null;
    if (isset($_FILES['comprobante']) && $_FILES['comprobante']['error'] == UPLOAD_ERR_OK) {
        $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/peluqueria/uploads/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $extension = pathinfo($_FILES['comprobante']['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '.' . $extension;
        $destination = $uploadDir . $filename;
        
        if (move_uploaded_file($_FILES['comprobante']['tmp_name'], $destination)) {
            $comprobante = $filename;
        } else {
            $error = "Error al subir el comprobante";
        }
    }
    
    if (!$error) {
        try {
            // Si está asociado a un cliente, agregar información adicional
            if ($cliente_id) {
                $descripcion .= " (Cliente ID: $cliente_id)";
            }
            
            $stmt = $pdo->prepare("INSERT INTO transacciones 
                                  (tipo, monto, categoria, descripcion, usuario_id, comprobante) 
                                  VALUES ('ingreso', ?, ?, ?, ?, ?)");
            $stmt->execute([$monto, $categoria, $descripcion, $_SESSION['usuario_id'], $comprobante]);
            
            $_SESSION['success'] = "Ingreso registrado correctamente";
            redirect('ingresos.php');
        } catch (PDOException $e) {
            $error = "Error al registrar el ingreso: " . $e->getMessage();
        }
    }
}
?>

<?php include '../../includes/header.php'; ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Registrar Nuevo Ingreso</h1>
    </div>
    
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    
    <div class="card">
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="monto" class="form-label">Monto</label>
                        <input type="number" step="0.01" class="form-control" id="monto" name="monto" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="categoria" class="form-label">Categoría</label>
                        <select class="form-select" id="categoria" name="categoria" required>
                            <option value="">Seleccionar categoría...</option>
                            <option value="servicio">Servicio</option>
                            <option value="venta_producto">Venta de Producto</option>
                            <option value="abono">Abono de Cliente</option>
                            <option value="otros">Otros Ingresos</option>
                        </select>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required></textarea>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="cliente_id" class="form-label">Cliente (opcional)</label>
                        <select class="form-select" id="cliente_id" name="cliente_id">
                            <option value="">No asociar a cliente</option>
                            <?php foreach ($clientes as $cliente): ?>
                                <option value="<?= $cliente['id'] ?>"><?= htmlspecialchars($cliente['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="comprobante" class="form-label">Comprobante (opcional)</label>
                        <input type="file" class="form-control" id="comprobante" name="comprobante" accept=".pdf,.jpg,.jpeg,.png">
                    </div>
                </div>
                
                <button type="submit" class="btn btn-success">Registrar Ingreso</button>
                <a href="ingresos.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</main>

<script>
// Script para mejorar la experiencia de usuario
document.addEventListener('DOMContentLoaded', function() {
    // Autocompletar descripción según categoría seleccionada
    const categoriaSelect = document.getElementById('categoria');
    const descripcionTextarea = document.getElementById('descripcion');
    
    categoriaSelect.addEventListener('change', function() {
        const categoria = this.value;
        let descripcion = '';
        
        switch(categoria) {
            case 'servicio':
                descripcion = 'Pago por servicio de peluquería';
                break;
            case 'venta_producto':
                descripcion = 'Venta de producto del inventario';
                break;
            case 'abono':
                descripcion = 'Abono realizado por cliente';
                break;
            case 'otros':
                descripcion = 'Otro tipo de ingreso';
                break;
        }
        
        descripcionTextarea.value = descripcion;
    });
    
    // Formatear monto mientras se escribe
    const montoInput = document.getElementById('monto');
    montoInput.addEventListener('blur', function() {
        if (this.value) {
            this.value = parseFloat(this.value).toFixed(2);
        }
    });
});
</script>

<?php include '../../includes/footer.php'; ?>