<?php
require_once '../../includes/config.php';
require_once '../../includes/functions.php';
checkAuth();
checkRole(['admin']);

$cliente_id = $_GET['id'] ?? null;
if (!$cliente_id) {
    redirect('listar.php');
}

// Obtener información del cliente
$stmt = $pdo->prepare("SELECT nombre FROM usuarios WHERE id = ? AND rol = 'cliente'");
$stmt->execute([$cliente_id]);
$cliente = $stmt->fetch();

if (!$cliente) {
    $_SESSION['error'] = "Cliente no encontrado";
    redirect('listar.php');
}

// Fechas por defecto: este mes
$inicio = date('Y-m-01');
$fin = date('Y-m-t');

// Procesar filtros
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $inicio = $_POST['inicio'] ?: $inicio;
    $fin = $_POST['fin'] ?: $fin;
}

// Obtener servicios realizados al cliente
$stmt = $pdo->prepare("SELECT sr.*, s.nombre as servicio_nombre, u.nombre as empleado_nombre
                      FROM servicios_realizados sr
                      JOIN servicios s ON sr.servicio_id = s.id
                      JOIN usuarios u ON sr.empleado_id = u.id
                      WHERE sr.cliente_id = ? AND DATE(sr.fecha) BETWEEN ? AND ?
                      ORDER BY sr.fecha DESC");
$stmt->execute([$cliente_id, $inicio, $fin]);
$servicios = $stmt->fetchAll();

// Calcular total gastado
$total = array_reduce($servicios, function($carry, $item) {
    return $carry + $item['precio'];
}, 0);
?>

<?php include '../../includes/header.php'; ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Historial de Servicios: <?= htmlspecialchars($cliente['nombre']) ?></h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="listar.php" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Volver
                </a>
            </div>
        </div>
    </div>
    
    <div class="card mb-4">
        <div class="card-body">
            <form method="POST" class="row g-3">
                <div class="col-md-5">
                    <label for="inicio" class="form-label">Fecha Inicio</label>
                    <input type="date" class="form-control" id="inicio" name="inicio" value="<?= $inicio ?>">
                </div>
                <div class="col-md-5">
                    <label for="fin" class="form-label">Fecha Fin</label>
                    <input type="date" class="form-control" id="fin" name="fin" value="<?= $fin ?>">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Filtrar</button>
                </div>
            </form>
        </div>
    </div>
    
    <div class="card mb-4">
        <div class="card-header">
            <h5>Resumen</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Cliente:</strong> <?= htmlspecialchars($cliente['nombre']) ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Período:</strong> <?= formatDate($inicio) ?> - <?= formatDate($fin) ?></p>
                    <p><strong>Total Servicios:</strong> <?= count($servicios) ?></p>
                    <p><strong>Total Gastado:</strong> <?= formatCurrency($total) ?></p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h5>Detalle de Servicios</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Servicio</th>
                            <th>Empleado</th>
                            <th>Precio</th>
                            <th>Notas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($servicios as $servicio): ?>
                        <tr>
                            <td><?= formatDate($servicio['fecha'], 'd/m/Y H:i') ?></td>
                            <td><?= htmlspecialchars($servicio['servicio_nombre']) ?></td>
                            <td><?= htmlspecialchars($servicio['empleado_nombre']) ?></td>
                            <td><?= formatCurrency($servicio['precio']) ?></td>
                            <td><?= htmlspecialchars($servicio['notas']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($servicios)): ?>
                        <tr>
                            <td colspan="5" class="text-center">No se encontraron servicios en este período</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Total:</th>
                            <th><?= formatCurrency($total) ?></th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</main>

<?php include '../../includes/footer.php'; ?>