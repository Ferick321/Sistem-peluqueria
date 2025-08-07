<?php
require_once '../../includes/config.php';
require_once '../../includes/functions.php';
checkAuth();
checkRole(['admin']);

// Obtener servicios
$servicios = $pdo->query("SELECT * FROM servicios ORDER BY nombre")->fetchAll();
?>

<?php include '../../includes/header.php'; ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Gestión de Servicios</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="agregar.php" class="btn btn-sm btn-primary">
                <i class="bi bi-plus-lg"></i> Nuevo Servicio
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Precio</th>
                            <th>Duración (min)</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($servicios as $servicio): ?>
                        <tr>
                            <td><?= htmlspecialchars($servicio['nombre']) ?></td>
                            <td><?= htmlspecialchars($servicio['descripcion']) ?></td>
                            <td><?= formatCurrency($servicio['precio']) ?></td>
                            <td><?= $servicio['duracion_min'] ?></td>
                            <td>
                                <span class="badge bg-<?= $servicio['activo'] ? 'success' : 'danger' ?>">
                                    <?= $servicio['activo'] ? 'Activo' : 'Inactivo' ?>
                                </span>
                            </td>
                            <td>
                                <a href="editar.php?id=<?= $servicio['id'] ?>" class="btn btn-sm btn-outline-primary">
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