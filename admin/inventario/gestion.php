<?php
require_once '../../includes/config.php';
require_once '../../includes/functions.php';
checkAuth();
checkRole(['admin']);

// Obtener productos del inventario
$productos = $pdo->query("SELECT * FROM inventario ORDER BY producto")->fetchAll();
?>

<?php include '../../includes/header.php'; ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Gestión de Inventario</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="entradas.php" class="btn btn-sm btn-outline-success me-2">
                <i class="bi bi-plus-circle"></i> Registrar Entrada
            </a>
            <a href="salidas.php" class="btn btn-sm btn-outline-danger me-2">
                <i class="bi bi-dash-circle"></i> Registrar Salida
            </a>
            <a href="agregar.php" class="btn btn-sm btn-primary">
                <i class="bi bi-plus-lg"></i> Nuevo Producto
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Descripción</th>
                            <th>Cantidad</th>
                            <th>Unidad</th>
                            <th>Precio Unitario</th>
                            <th>Stock Mínimo</th>
                            <th>Proveedor</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($productos as $producto): ?>
                        <tr class="<?= $producto['cantidad'] <= $producto['stock_minimo'] ? 'table-warning' : '' ?>">
                            <td><?= htmlspecialchars($producto['producto']) ?></td>
                            <td><?= htmlspecialchars($producto['descripcion']) ?></td>
                            <td><?= $producto['cantidad'] ?></td>
                            <td><?= $producto['unidad_medida'] ?></td>
                            <td><?= $producto['precio_unitario'] ? formatCurrency($producto['precio_unitario']) : '' ?></td>
                            <td><?= $producto['stock_minimo'] ?></td>
                            <td><?= htmlspecialchars($producto['proveedor']) ?></td>
                            <td>
                                <a href="editar.php?id=<?= $producto['id'] ?>" class="btn btn-sm btn-outline-primary">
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