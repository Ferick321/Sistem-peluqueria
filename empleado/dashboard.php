<?php
require_once '../includes/config.php';

checkAuth();
checkRole(['empleado']);
?>

<?php include '../includes/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar para empleados -->
        <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
            <div class="position-sticky pt-3">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard.php">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="servicios/registrar.php">
                            <i class="bi bi-plus-circle"></i> Registrar Servicio
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="servicios/historial.php">
                            <i class="bi bi-clock-history"></i> Mi Historial
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="perfil.php">
                            <i class="bi bi-person"></i> Mi Perfil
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
                <h1 class="h2">Bienvenido, <?= htmlspecialchars($_SESSION['nombre']) ?></h1>
            </div>

            <!-- Resumen del día -->
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h5 class="card-title">Servicios Hoy</h5>
                            <?php
                            $hoy = date('Y-m-d');
                            $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM servicios_realizados 
                                                   WHERE empleado_id = ? AND DATE(fecha) = ?");
                            $stmt->execute([$_SESSION['usuario_id'], $hoy]);
                            $servicios = $stmt->fetch();
                            ?>
                            <p class="card-text h4"><?= $servicios['total'] ?? 0 ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h5 class="card-title">Ingresos Hoy</h5>
                            <?php
                            $stmt = $pdo->prepare("SELECT SUM(precio) as total FROM servicios_realizados 
                                                   WHERE empleado_id = ? AND DATE(fecha) = ?");
                            $stmt->execute([$_SESSION['usuario_id'], $hoy]);
                            $ingresos = $stmt->fetch();
                            ?>
                            <p class="card-text h4">$<?= number_format($ingresos['total'] ?? 0, 2) ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Últimos servicios realizados -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Mis Últimos Servicios</h5>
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
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $stmt = $pdo->prepare("SELECT sr.fecha, sr.precio, 
                                    c.nombre as cliente, s.nombre as servicio
                                    FROM servicios_realizados sr
                                    JOIN usuarios c ON sr.cliente_id = c.id
                                    JOIN servicios s ON sr.servicio_id = s.id
                                    WHERE sr.empleado_id = ?
                                    ORDER BY sr.fecha DESC LIMIT 5");
                                $stmt->execute([$_SESSION['usuario_id']]);
                                while ($row = $stmt->fetch()):
                                ?>
                                <tr>
                                    <td><?= date('d/m/Y H:i', strtotime($row['fecha'])) ?></td>
                                    <td><?= htmlspecialchars($row['cliente']) ?></td>
                                    <td><?= htmlspecialchars($row['servicio']) ?></td>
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