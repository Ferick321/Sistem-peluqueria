<?php
require_once '../../includes/config.php';
checkAuth();
checkRole(['admin']);

// Obtener el ID del servicio a editar
$servicio_id = $_GET['id'] ?? null;
if (!$servicio_id) {
    $_SESSION['error'] = "Servicio no especificado";
    redirect('listar.php');
}

// Obtener los datos del servicio
$stmt = $pdo->prepare("SELECT * FROM servicios WHERE id = ?");
$stmt->execute([$servicio_id]);
$servicio = $stmt->fetch();

if (!$servicio) {
    $_SESSION['error'] = "Servicio no encontrado";
    redirect('listar.php');
}

$error = '';
$success = '';

// Procesar el formulario de edición
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    $precio = (float)$_POST['precio'];
    $duracion = (int)$_POST['duracion'];
    $activo = isset($_POST['activo']) ? 1 : 0;
    
    try {
        $stmt = $pdo->prepare("UPDATE servicios SET 
                              nombre = ?, 
                              descripcion = ?, 
                              precio = ?, 
                              duracion_min = ?, 
                              activo = ?
                              WHERE id = ?");
        $stmt->execute([$nombre, $descripcion, $precio, $duracion, $activo, $servicio_id]);
        
        $_SESSION['success'] = "Servicio actualizado correctamente";
        redirect('listar.php');
    } catch (PDOException $e) {
        $error = "Error al actualizar el servicio: " . $e->getMessage();
    }
}
?>

<?php include '../../includes/header.php'; ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Editar Servicio</h1>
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
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre del Servicio</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" 
                           value="<?= htmlspecialchars($servicio['nombre']) ?>" required>
                </div>
                
                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" 
                              rows="3"><?= htmlspecialchars($servicio['descripcion']) ?></textarea>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="precio" class="form-label">Precio ($)</label>
                        <input type="number" step="0.01" class="form-control" id="precio" name="precio" 
                               value="<?= htmlspecialchars($servicio['precio']) ?>" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="duracion" class="form-label">Duración (minutos)</label>
                        <input type="number" class="form-control" id="duracion" name="duracion" 
                               value="<?= htmlspecialchars($servicio['duracion_min']) ?>" required>
                    </div>
                </div>
                
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="activo" name="activo" 
                           <?= $servicio['activo'] ? 'checked' : '' ?>>
                    <label class="form-check-label" for="activo">Servicio activo</label>
                </div>
                
                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                <a href="listar.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</main>

<?php include '../../includes/footer.php'; ?>