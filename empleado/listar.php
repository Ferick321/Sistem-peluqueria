<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
checkAuth();
checkRole(['admin']);

// Obtener empleados
$empleados = $pdo->query("SELECT u.id, u.nombre, u.email, u.telefono, u.activo, 
                         e.fecha_contratacion, e.salario_base, e.especialidad
                         FROM usuarios u
                         JOIN empleados e ON u.id = e.usuario_id
                         WHERE u.rol = 'empleado'
                         ORDER BY u.nombre")->fetchAll();
?>

<?php include '../includes/header.php'; ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Gestión de Empleados</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="agregar.php" class="btn btn-sm btn-primary">
                <i class="bi bi-plus-lg"></i> Nuevo Empleado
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
                            <th>Especialidad</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                            <th>Salario Base</th>
                            <th>Fecha Contratación</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($empleados as $empleado): ?>
                        <tr>
                            <td><?= htmlspecialchars($empleado['nombre']) ?></td>
                            <td><?= htmlspecialchars($empleado['especialidad']) ?></td>
                            <td><?= htmlspecialchars($empleado['email']) ?></td>
                            <td><?= htmlspecialchars($empleado['telefono']) ?></td>
                            <td><?= formatCurrency($empleado['salario_base']) ?></td>
                            <td><?= formatDate($empleado['fecha_contratacion']) ?></td>
                            <td>
                                <span class="badge bg-<?= $empleado['activo'] ? 'success' : 'danger' ?>">
                                    <?= $empleado['activo'] ? 'Activo' : 'Inactivo' ?>
                                </span>
                            </td>
                            <td>
                                <a href="editar.php?id=<?= $empleado['id'] ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="reportes.php?id=<?= $empleado['id'] ?>" class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-file-earmark-text"></i>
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

<?php include '../includes/footer.php'; ?>