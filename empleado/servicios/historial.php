
<?php
require_once '../../includes/config.php';
checkAuth();
checkRole(['empleado']);

// Obtener servicios realizados por el empleado
$servicios = $pdo->prepare("SELECT sr.*, s.nombre as servicio_nombre, c.nombre as cliente_nombre
                           FROM servicios_realizados sr
                           JOIN servicios s ON sr.servicio_id = s.id
                           JOIN usuarios c ON sr.cliente_id = c.id
                           WHERE sr.empleado_id = ?
                           ORDER BY sr.fecha DESC");
$servicios->execute([$_SESSION['usuario_id']]);
?>

<?php include '../../includes/header.php'; ?>
<div class="container-fluid">
  <div class="row">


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
                        <?php while ($servicio = $servicios->fetch()): ?>
                        <tr>
                            <td><?= date('d/m/Y H:i', strtotime($servicio['fecha'])) ?></td>
                            <td><?= htmlspecialchars($servicio['cliente_nombre']) ?></td>
                            <td><?= htmlspecialchars($servicio['servicio_nombre']) ?></td>
                            <td>$<?= number_format($servicio['precio'], 2) ?></td>
                            <td><?= htmlspecialchars($servicio['notas']) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<?php include '../../includes/footer.php'; ?>