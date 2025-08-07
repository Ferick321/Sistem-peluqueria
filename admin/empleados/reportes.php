<?php
require_once '../../includes/config.php';
require_once '../../includes/functions.php';
checkAuth();
checkRole(['admin']);

$empleado_id = $_GET['id'] ?? null;
if (!$empleado_id) {
    $_SESSION['error'] = "No se ha especificado un empleado";
    redirect('listar.php');
}

// Obtener información del empleado
$stmt = $pdo->prepare("SELECT u.id, u.nombre, u.email, u.telefono, u.activo, 
                      e.fecha_contratacion, e.salario_base, e.especialidad
                      FROM usuarios u
                      JOIN empleados e ON u.id = e.usuario_id
                      WHERE u.id = ?");
$stmt->execute([$empleado_id]);
$empleado = $stmt->fetch();

if (!$empleado) {
    $_SESSION['error'] = "Empleado no encontrado";
    redirect('listar.php');
}

// Fechas por defecto: este mes
$inicio = date('Y-m-01');
$fin = date('Y-m-t');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $inicio = $_POST['inicio'] ?: $inicio;
    $fin = $_POST['fin'] ?: $fin;
}

// Obtener servicios realizados
$query = "SELECT sr.id, sr.fecha, sr.precio, sr.notas,
          s.nombre as servicio_nombre,
          c.nombre as cliente_nombre
          FROM servicios_realizados sr
          JOIN servicios s ON sr.servicio_id = s.id
          JOIN usuarios c ON sr.cliente_id = c.id
          WHERE sr.empleado_id = ?
          AND DATE(sr.fecha) BETWEEN ? AND ?
          ORDER BY sr.fecha DESC";

$stmt = $pdo->prepare($query);
$stmt->execute([$empleado_id, $inicio, $fin]);
$servicios = $stmt->fetchAll();

// Calcular total
$total = array_reduce($servicios, function($sum, $servicio) {
    return $sum + $servicio['precio'];
}, 0);

// Obtener estadísticas con COALESCE para manejar NULLs
// Obtener estadísticas
$stmt = $pdo->prepare("SELECT 
                      COUNT(*) as total_servicios, 
                      SUM(precio) as total_ingresos,
                      MIN(fecha) as primera_fecha,
                      MAX(fecha) as ultima_fecha
                      FROM servicios_realizados
                      WHERE empleado_id = ?");
$stmt->execute([$empleado_id]);
$estadisticas = $stmt->fetch();

// Manejar valores nulos
$estadisticas['total_ingresos'] = $estadisticas['total_ingresos'] ?? 0;
if ($estadisticas['total_servicios'] == 0) {
    $estadisticas['primera_fecha'] = null;
    $estadisticas['ultima_fecha'] = null;
}
?>
<?php include '../../includes/header.php'; ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Reporte de Servicios: <?= htmlspecialchars($empleado['nombre']) ?></h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.print()">
                    <i class="bi bi-printer"></i> Imprimir
                </button>
                <a href="listar.php" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Volver
                </a>
            </div>
        </div>
    </div>
    
    <!-- Filtros de fecha -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="POST" class="row g-3">
                <div class="col-md-5">
                    <label for="inicio" class="form-label">Fecha Inicio</label>
                    <input type="date" class="form-control" id="inicio" name="inicio" 
                           value="<?= htmlspecialchars($inicio) ?>" required>
                </div>
                <div class="col-md-5">
                    <label for="fin" class="form-label">Fecha Fin</label>
                    <input type="date" class="form-control" id="fin" name="fin" 
                           value="<?= htmlspecialchars($fin) ?>" required>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Filtrar</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Resumen del empleado -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Información del Empleado</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Nombre:</strong> <?= htmlspecialchars($empleado['nombre']) ?></p>
                    <p><strong>Especialidad:</strong> <?= htmlspecialchars($empleado['especialidad']) ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($empleado['email']) ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Teléfono:</strong> <?= htmlspecialchars($empleado['telefono']) ?></p>
                    <p><strong>Fecha de Contratación:</strong> <?= formatDate($empleado['fecha_contratacion']) ?></p>
                    <p><strong>Salario Base:</strong> <?= formatCurrency($empleado['salario_base']) ?></p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Estadísticas generales -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Total Servicios</h5>
                    <p class="card-text h3"><?= $estadisticas['total_servicios'] ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Total Ingresos</h5>
                    <p class="card-text h3"><?= formatCurrency($estadisticas['total_ingresos']) ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Período Activo</h5>
                    <p class="card-text">
                        <?= formatDate($estadisticas['primera_fecha']) ?> - 
                        <?= formatDate($estadisticas['ultima_fecha']) ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Reporte del período seleccionado -->
    <div class="card mb-4">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Servicios realizados</h5>
                <span class="badge bg-primary">
                    <?= formatDate($inicio) ?> - <?= formatDate($fin) ?>
                </span>
            </div>
        </div>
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
                        <?php if (count($servicios) > 0): ?>
                            <?php foreach ($servicios as $servicio): ?>
                            <tr>
                                <td><?= formatDate($servicio['fecha'], 'd/m/Y H:i') ?></td>
                                <td><?= htmlspecialchars($servicio['cliente_nombre']) ?></td>
                                <td><?= htmlspecialchars($servicio['servicio_nombre']) ?></td>
                                <td><?= formatCurrency($servicio['precio']) ?></td>
                                <td><?= htmlspecialchars($servicio['notas']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center">No se encontraron servicios en este período</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                    <tfoot>
                        <tr class="table-active">
                            <th colspan="3" class="text-end">Total del período:</th>
                            <th><?= formatCurrency($total) ?></th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Gráfico de servicios por mes (opcional) -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Resumen Mensual</h5>
        </div>
        <div class="card-body">
            <canvas id="graficoServicios" height="100"></canvas>
        </div>
    </div>
</main>

<!-- Script para el gráfico -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Datos para el gráfico (simulados - en producción deberías obtenerlos de la base de datos)
    const ctx = document.getElementById('graficoServicios').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
            datasets: [{
                label: 'Servicios realizados',
                data: [12, 19, 15, 20, 18, 25, 22, 30, 28, 25, 20, 18],
                backgroundColor: 'rgba(54, 162, 235, 0.5)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }, {
                label: 'Ingresos generados ($)',
                data: [450, 600, 550, 750, 680, 900, 820, 1100, 1050, 950, 800, 700],
                backgroundColor: 'rgba(75, 192, 192, 0.5)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1,
                type: 'line',
                yAxisID: 'y1'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Actividad mensual del empleado'
                },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Cantidad de servicios'
                    }
                },
                y1: {
                    beginAtZero: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Ingresos ($)'
                    },
                    grid: {
                        drawOnChartArea: false
                    }
                }
            }
        }
    });
});
</script>

<?php include '../../includes/footer.php'; ?>