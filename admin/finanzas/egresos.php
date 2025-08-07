<?php
require_once '../../includes/config.php';
require_once '../../includes/functions.php';
checkAuth();
checkRole(['admin']);

// Obtener egresos
$egresos = $pdo->query("SELECT t.*, u.nombre as usuario_nombre 
                       FROM transacciones t
                       JOIN usuarios u ON t.usuario_id = u.id
                       WHERE t.tipo = 'egreso'
                       ORDER BY t.fecha DESC")->fetchAll();
?>

<?php include '../../includes/header.php'; ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Registro de Egresos</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="agregar_egreso.php" class="btn btn-sm btn-danger">
                <i class="bi bi-plus-lg"></i> Nuevo Egreso
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Categoría</th>
                            <th>Descripción</th>
                            <th>Monto</th>
                            <th>Registrado por</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($egresos as $egreso): ?>
                        <tr>
                            <td><?= formatDate($egreso['fecha'], 'd/m/Y H:i') ?></td>
                            <td><?= htmlspecialchars($egreso['categoria']) ?></td>
                            <td><?= htmlspecialchars($egreso['descripcion']) ?></td>
                            <td><?= formatCurrency($egreso['monto']) ?></td>
                            <td><?= htmlspecialchars($egreso['usuario_nombre']) ?></td>
                            <td>
                                <?php if ($egreso['comprobante']): ?>
                                    <a href="<?= SITE_URL ?>/uploads/<?= $egreso['comprobante'] ?>" target="_blank" class="btn btn-sm btn-outline-info">
                                        <i class="bi bi-file-earmark-text"></i>
                                    </a>
                                <?php endif; ?>
                                <a href="editar_egreso.php?id=<?= $egreso['id'] ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<?php include '../../includes/footer.php'; ?>