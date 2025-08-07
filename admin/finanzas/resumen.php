<?php
require_once '../../includes/config.php';
checkAuth();
checkRole(['admin']);

// Fechas por defecto: este mes
$inicio = date('Y-m-01');
$fin = date('Y-m-t');

// Procesar filtros
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $inicio = $_POST['inicio'] ?: $inicio;
    $fin = $_POST['fin'] ?: $fin;
}

// Obtener resumen de ingresos y egresos
$stmt = $pdo->prepare("SELECT 
    SUM(CASE WHEN tipo = 'ingreso' THEN monto ELSE 0 END) as total_ingresos,
    SUM(CASE WHEN tipo = 'egreso' THEN monto ELSE 0 END) as total_egresos
    FROM transacciones
    WHERE fecha BETWEEN ? AND ?");
$stmt->execute([$inicio, $fin]);
$resumen = $stmt->fetch();

// Obtener categorías de egresos
$stmt = $pdo->prepare("SELECT categoria, SUM(monto) as total 
    FROM transacciones 
    WHERE tipo = 'egreso' AND fecha BETWEEN ? AND ?
    GROUP BY categoria
    ORDER BY total DESC");
$stmt->execute([$inicio, $fin]);
$categorias_egresos = $stmt->fetchAll();

// Obtener categorías de ingresos
$stmt = $pdo->prepare("SELECT categoria, SUM(monto) as total 
    FROM transacciones 
    WHERE tipo = 'ingreso' AND fecha BETWEEN ? AND ?
    GROUP BY categoria
    ORDER BY total DESC");
$stmt->execute([$inicio, $fin]);
$categorias_ingresos = $stmt->fetchAll();
?>

<?php include '../../includes/header.php'; ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Resumen Financiero</h1>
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
    
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Total Ingresos</h5>
                    <p class="card-text h3">$<?= number_format($resumen['total_ingresos'] ?? 0, 2) ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card text-white bg-danger">
                <div class="card-body">
                    <h5 class="card-title">Total Egresos</h5>
                    <p class="card-text h3">$<?= number_format($resumen['total_egresos'] ?? 0, 2) ?></p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5>Ingresos por Categoría</h5>
                </div>
                <div class="card-body">
                    <?php if ($categorias_ingresos): ?>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Categoría</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($categorias_ingresos as $categoria): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($categoria['categoria']) ?></td>
                                            <td>$<?= number_format($categoria['total'], 2) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">No hay datos de ingresos en el período seleccionado</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5>Egresos por Categoría</h5>
                </div>
                <div class="card-body">
                    <?php if ($categorias_egresos): ?>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Categoría</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($categorias_egresos as $categoria): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($categoria['categoria']) ?></td>
                                            <td>$<?= number_format($categoria['total'], 2) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">No hay datos de egresos en el período seleccionado</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include '../../includes/footer.php'; ?>