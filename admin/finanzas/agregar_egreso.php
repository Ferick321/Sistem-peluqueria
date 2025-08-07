<?php
require_once '../../includes/config.php';
checkAuth();
checkRole(['admin']);

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $monto = (float)$_POST['monto'];
    $categoria = trim($_POST['categoria']);
    $descripcion = trim($_POST['descripcion']);
    
    // Manejo de archivo (comprobante)
    $comprobante = null;
    if (isset($_FILES['comprobante']) && $_FILES['comprobante']['error'] == UPLOAD_ERR_OK) {
        $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/peluqueria/uploads/';
        
        // Crear carpeta si no existe
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        // Generar nombre único para el archivo
        $extension = pathinfo($_FILES['comprobante']['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '.' . $extension;
        $destination = $uploadDir . $filename;
        
        // Mover el archivo subido
        if (move_uploaded_file($_FILES['comprobante']['tmp_name'], $destination)) {
            $comprobante = $filename;
        } else {
            $error = "Error al subir el comprobante";
        }
    }
    
    if (!$error) {
        try {
            $stmt = $pdo->prepare("INSERT INTO transacciones 
                                  (tipo, monto, categoria, descripcion, usuario_id, comprobante) 
                                  VALUES ('egreso', ?, ?, ?, ?, ?)");
            $stmt->execute([$monto, $categoria, $descripcion, $_SESSION['usuario_id'], $comprobante]);
            
            $_SESSION['success'] = "Egreso registrado correctamente";
            redirect('egresos.php');
        } catch (PDOException $e) {
            $error = "Error al registrar el egreso: " . $e->getMessage();
        }
    }
}
?>

<?php include '../../includes/header.php'; ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Registrar Nuevo Egreso</h1>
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
                            <option value="nomina">Nómina</option>
                            <option value="alquiler">Alquiler</option>
                            <option value="servicios">Servicios (luz, agua, etc.)</option>
                            <option value="inventario">Compra de inventario</option>
                            <option value="mantenimiento">Mantenimiento</option>
                            <option value="otros">Otros</option>
                        </select>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required></textarea>
                </div>
                
                <div class="mb-3">
                    <label for="comprobante" class="form-label">Comprobante (opcional)</label>
                    <input type="file" class="form-control" id="comprobante" name="comprobante" accept=".pdf,.jpg,.jpeg,.png">
                </div>
                
                <button type="submit" class="btn btn-danger">Registrar Egreso</button>
                <a href="egresos.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</main>

<?php include '../../includes/footer.php'; ?>