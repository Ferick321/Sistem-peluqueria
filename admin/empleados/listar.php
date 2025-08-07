<?php
require_once '../../includes/config.php';
require_once '../../includes/functions.php';
checkAuth();
checkRole(['admin']);

// Obtener empleados con información extendida
$empleados = $pdo->query("SELECT u.id, u.nombre, u.email, u.telefono, u.activo, 
                         e.fecha_contratacion, e.salario_base, e.especialidad,
                         COUNT(sr.id) as total_servicios,
                         COALESCE(SUM(sr.precio), 0) as total_ingresos
                         FROM usuarios u
                         JOIN empleados e ON u.id = e.usuario_id
                         LEFT JOIN servicios_realizados sr ON u.id = sr.empleado_id
                         WHERE u.rol = 'empleado'
                         GROUP BY u.id
                         ORDER BY u.nombre")->fetchAll();

// Procesar búsqueda si existe
$busqueda = $_GET['busqueda'] ?? '';
if ($busqueda) {
    $stmt = $pdo->prepare("SELECT u.id, u.nombre, u.email, u.telefono, u.activo, 
                          e.fecha_contratacion, e.salario_base, e.especialidad,
                          COUNT(sr.id) as total_servicios,
                          COALESCE(SUM(sr.precio), 0) as total_ingresos
                          FROM usuarios u
                          JOIN empleados e ON u.id = e.usuario_id
                          LEFT JOIN servicios_realizados sr ON u.id = sr.empleado_id
                          WHERE u.rol = 'empleado' 
                          AND (u.nombre LIKE ? OR u.email LIKE ? OR u.telefono LIKE ? OR e.especialidad LIKE ?)
                          GROUP BY u.id
                          ORDER BY u.nombre");
    $terminoBusqueda = "%$busqueda%";
    $stmt->execute([$terminoBusqueda, $terminoBusqueda, $terminoBusqueda, $terminoBusqueda]);
    $empleados = $stmt->fetchAll();
}
?>

<?php include '../../includes/header.php'; ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Gestión de Empleados</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="agregar.php" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg"></i> Nuevo Empleado
                </a>
            </div>
        </div>
    </div>

    <!-- Barra de búsqueda -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-8">
                    <input type="text" class="form-control" name="busqueda" placeholder="Buscar empleados..." value="<?= htmlspecialchars($busqueda) ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Buscar
                    </button>
                </div>
                <div class="col-md-2">
                    <a href="listar.php" class="btn btn-secondary w-100">
                        <i class="bi bi-arrow-counterclockwise"></i> Limpiar
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Nombre</th>
                            <th>Contacto</th>
                            <th>Especialidad</th>
                            <th>Servicios</th>
                            <th>Ingresos</th>
                            <th>Salario</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($empleados)): ?>
                            <tr>
                                <td colspan="8" class="text-center py-4">No se encontraron empleados</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($empleados as $empleado): ?>
                            <tr>
                                <td>
                                    <strong><?= htmlspecialchars($empleado['nombre']) ?></strong>
                                    <small class="d-block text-muted"><?= htmlspecialchars($empleado['email']) ?></small>
                                </td>
                                <td>
                                    <?= htmlspecialchars($empleado['telefono']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($empleado['especialidad']) ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-primary rounded-pill">
                                        <?= $empleado['total_servicios'] ?>
                                    </span>
                                </td>
                                <td class="text-success">
                                    <strong><?= formatCurrency($empleado['total_ingresos']) ?></strong>
                                </td>
                                <td>
                                    <?= formatCurrency($empleado['salario_base']) ?>
                                    <small class="d-block text-muted"><?= formatDate($empleado['fecha_contratacion']) ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $empleado['activo'] ? 'success' : 'danger' ?>">
                                        <?= $empleado['activo'] ? 'Activo' : 'Inactivo' ?>
                                    </span>
                                </td>
                                <td>
    <div class="form-check form-switch">
        <input class="form-check-input" type="checkbox" role="switch" 
               id="activo-<?= $empleado['id'] ?>" 
               <?= $empleado['activo'] ? 'checked' : '' ?>
               onchange="cambiarEstado(<?= $empleado['id'] ?>, this.checked ? 1 : 0)">
        <label class="form-check-label" for="activo-<?= $empleado['id'] ?>"></label>
    </div>
</td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="editar.php?id=<?= $empleado['id'] ?>" class="btn btn-outline-primary" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="reportes.php?id=<?= $empleado['id'] ?>" class="btn btn-outline-info" title="Reportes">
                                            <i class="bi bi-graph-up"></i>
                                        </a>
                                        <a href="../../includes/activar_usuario.php?id=<?= $empleado['id'] ?>&estado=<?= $empleado['activo'] ? 0 : 1 ?>" 
                                           class="btn btn-<?= $empleado['activo'] ? 'outline-danger' : 'outline-success' ?>" 
                                           title="<?= $empleado['activo'] ? 'Desactivar' : 'Activar' ?>"
                                           onclick="return confirm('¿Estás seguro de <?= $empleado['activo'] ? 'desactivar' : 'activar' ?> este empleado?')">
                                            <i class="bi bi-power"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Mostrar resumen si no hay búsqueda -->
            <?php if (!$busqueda): ?>
            <div class="mt-4 pt-3 border-top">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h5 class="card-title">Total Empleados</h5>
                                <p class="card-text display-6"><?= count($empleados) ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h5 class="card-title">Total Servicios</h5>
                                <p class="card-text display-6"><?= array_sum(array_column($empleados, 'total_servicios')) ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h5 class="card-title">Total Ingresos</h5>
                                <p class="card-text display-6"><?= formatCurrency(array_sum(array_column($empleados, 'total_ingresos'))) ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include '../../includes/footer.php'; ?>