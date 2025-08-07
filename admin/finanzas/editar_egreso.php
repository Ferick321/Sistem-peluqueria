<?php
require_once '../../includes/config.php';
checkAuth();
checkRole(['admin']);

$error = '';
$success = '';

// Obtener el ID del egreso a editar
$egreso_id = $_GET['id'] ?? null;
if (!$egreso_id) {
    $_SESSION['error'] = "No se especificó el egreso a editar";
    redirect('egresos.php');
}

// Obtener los datos actuales del egreso
$stmt = $pdo->prepare("SELECT * FROM transacciones WHERE id = ? AND tipo = 'egreso'");
$stmt->execute([$egreso_id]);
$egreso = $stmt->fetch();

if (!$egreso) {
    $_SESSION['error'] = "Egreso no encontrado";
    redirect('egresos.php');
}

// Procesar el formulario de edición
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $monto = (float)$_POST['monto'];
    $categoria = trim($_POST['categoria']);
    $descripcion = trim($_POST['descripcion']);
    
    // Manejo de archivo
    $comprobante = $egreso['comprobante'];
    if (isset($_FILES['comprobante']) && $_FILES['comprobante']['error'] == UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../../../uploads/';
        
        // Eliminar el comprobante anterior si existe
        if ($comprobante && file_exists($uploadDir . $comprobante)) {
            unlink($uploadDir . $comprobante);
        }
        
        // Subir el nuevo archivo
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
            $stmt = $pdo->prepare("UPDATE transacciones 
                                  SET monto = ?, categoria = ?, descripcion = ?, comprobante = ?
                                  WHERE id = ?");
            $stmt->execute([$monto, $categoria, $descripcion, $comprobante, $egreso_id]);
            
            $_SESSION['success'] = "Egreso actualizado correctamente";
            redirect('egresos.php');
        } catch (PDOException $e) {
            $error = "Error al actualizar el egreso: " . $e->getMessage();
        }
    }
}
?>

<?php include '../../includes/header.php'; ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Editar Egreso</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="egresos.php" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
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
                        <input type="number" step="0.01" class="form-control" id="monto" name="monto" 
                               value="<?= htmlspecialchars($egreso['monto']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="categoria" class="form-label">Categoría</label>
                        <select class="form-select" id="categoria" name="categoria" required>
                            <option value="nomina" <?= $egreso['categoria'] == 'nomina' ? 'selected' : '' ?>>Nómina</option>
                            <option value="alquiler" <?= $egreso['categoria'] == 'alquiler' ? 'selected' : '' ?>>Alquiler</option>
                            <option value="servicios" <?= $egreso['categoria'] == 'servicios' ? 'selected' : '' ?>>Servicios (luz, agua, etc.)</option>
                            <option value="inventario" <?= $egreso['categoria'] == 'inventario' ? 'selected' : '' ?>>Compra de inventario</option>
                            <option value="mantenimiento" <?= $egreso['categoria'] == 'mantenimiento' ? 'selected' : '' ?>>Mantenimiento</option>
                            <option value="otros" <?= $egreso['categoria'] == 'otros' ? 'selected' : '' ?>>Otros</option>
                        </select>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required><?= 
                        htmlspecialchars($egreso['descripcion']) ?></textarea>
                </div>
                
                <div class="mb-3">
                    <label for="comprobante" class="form-label">Comprobante actual:</label>
                    <?php if ($egreso['comprobante']): ?>
                        <div class="mb-2">
                            <a href="<?= SITE_URL ?>/uploads/<?= $egreso['comprobante'] ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-file-earmark-text"></i> Ver comprobante actual
                            </a>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">No hay comprobante subido</p>
                    <?php endif; ?>
                    
                    <label for="comprobante" class="form-label">Nuevo comprobante (opcional):</label>
                    <input type="file" class="form-control" id="comprobante" name="comprobante" accept=".pdf,.jpg,.jpeg,.png">
                </div>
                
                <button type="submit" class="btn btn-primary">Actualizar Egreso</button>
                <a href="egresos.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</main>

<?php include '../../includes/footer.php'; ?>