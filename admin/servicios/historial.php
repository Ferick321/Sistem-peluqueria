<?php
require_once '../../../includes/config.php';
checkAuth();
checkRole(['empleado']);

// Obtener servicios realizados por el empleado
$servicios = generarReporteServicios($_SESSION['usuario_id']);
?>

<?php include '../../../includes/header.php'; ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Mi Historial de Servicios</h1>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Cliente</th>
                            <th>Servicio</th>
                            <th>Precio</th>
                            <th>Notas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($servicios as $servicio): ?>
                        <tr>
                            <td><?= formatDate($servicio['fecha'], 'd/m/Y H:i') ?></td>
                            <td><?= htmlspecialchars($servicio['cliente_nombre']) ?></td>
                            <td><?= htmlspecialchars($servicio['servicio_nombre']) ?></td>
                            <td><?= formatCurrency($servicio['precio']) ?></td>
                            <td><?= htmlspecialchars($servicio['notas']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<?php include '../../../includes/footer.php'; ?>