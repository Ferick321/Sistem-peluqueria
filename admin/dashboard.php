<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
checkAuth();
checkRole(['admin']);
?>

<?php include '../includes/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
            <div class="position-sticky pt-3">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard.php">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="inventario/gestion.php">
                            <i class="bi bi-box-seam"></i> Inventario
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="finanzas/ingresos.php">
                            <i class="bi bi-cash-stack"></i> Finanzas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="empleados/listar.php">
                            <i class="bi bi-people"></i> Empleados
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="clientes/listar.php">
                            <i class="bi bi-person-lines-fill"></i> Clientes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="servicios/listar.php">
                            <i class="bi bi-scissors"></i> Servicios
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../logout.php">
                            <i class="bi bi-box-arrow-right"></i> Salir
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Dashboard</h1>
            </div>

            <!-- Resumen Rápido -->
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h5 class="card-title">Ingresos Hoy</h5>
                            <?php
                            $hoy = date('Y-m-d');
                            $stmt = $pdo->prepare("SELECT SUM(monto) as total FROM transacciones WHERE tipo = 'ingreso' AND DATE(fecha) = ?");
                            $stmt->execute([$hoy]);
                            $ingresos = $stmt->fetch();
                            ?>
                            <p class="card-text h4">$<?= number_format($ingresos['total'] ?? 0, 2) ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card bg-danger text-white">
                        <div class="card-body">
                            <h5 class="card-title">Egresos Hoy</h5>
                            <?php
                            $stmt = $pdo->prepare("SELECT SUM(monto) as total FROM transacciones WHERE tipo = 'egreso' AND DATE(fecha) = ?");
                            $stmt->execute([$hoy]);
                            $egresos = $stmt->fetch();
                            ?>
                            <p class="card-text h4">$<?= number_format($egresos['total'] ?? 0, 2) ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h5 class="card-title">Servicios Hoy</h5>
                            <?php
                            $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM servicios_realizados WHERE DATE(fecha) = ?");
                            $stmt->execute([$hoy]);
                            $servicios = $stmt->fetch();
                            ?>
                            <p class="card-text h4"><?= $servicios['total'] ?? 0 ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Últimos Servicios -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Últimos Servicios Realizados</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Cliente</th>
                                    <th>Servicio</th>
                                    <th>Empleado</th>
                                    <th>Precio</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $stmt = $pdo->query("SELECT sr.id, sr.fecha, sr.precio, 
                                    c.nombre as cliente, e.nombre as empleado, s.nombre as servicio
                                    FROM servicios_realizados sr
                                    JOIN usuarios c ON sr.cliente_id = c.id
                                    JOIN usuarios e ON sr.empleado_id = e.id
                                    JOIN servicios s ON sr.servicio_id = s.id
                                    ORDER BY sr.fecha DESC LIMIT 5");
                                while ($row = $stmt->fetch()):
                                ?>
                                <tr>
                                    <td><?= date('d/m/Y H:i', strtotime($row['fecha'])) ?></td>
                                    <td><?= htmlspecialchars($row['cliente']) ?></td>
                                    <td><?= htmlspecialchars($row['servicio']) ?></td>
                                    <td><?= htmlspecialchars($row['empleado']) ?></td>
                                    <td>$<?= number_format($row['precio'], 2) ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../includes/footer.php'; ?>