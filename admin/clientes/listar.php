<?php
require_once '../../includes/config.php';
checkAuth();
checkRole(['admin']);

// Obtener clientes
$clientes = $pdo->query("SELECT id, nombre, email, telefono, cedula, direccion, activo 
                        FROM usuarios 
                        WHERE rol = 'cliente'
                        ORDER BY nombre")->fetchAll();
?>

<?php include '../../includes/header.php'; ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Gestión de Clientes</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="agregar.php" class="btn btn-sm btn-primary">
                <i class="bi bi-plus-lg"></i> Nuevo Cliente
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
                            <th>Email</th>
                            <th>Teléfono</th>
                            <th>Cédula</th>
                            <th>Dirección</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clientes as $cliente): ?>
                        <tr>
                            <td><?= htmlspecialchars($cliente['nombre']) ?></td>
                            <td><?= htmlspecialchars($cliente['email']) ?></td>
                            <td><?= htmlspecialchars($cliente['telefono']) ?></td>
                            <td><?= htmlspecialchars($cliente['cedula']) ?></td>
                            <td><?= htmlspecialchars($cliente['direccion']) ?></td>
                            <td>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" 
                                           id="activo-<?= $cliente['id'] ?>" 
                                           <?= $cliente['activo'] ? 'checked' : '' ?>
                                           onchange="cambiarEstado(<?= $cliente['id'] ?>, this.checked ? 1 : 0, 'cliente')">
                                    <label class="form-check-label" for="activo-<?= $cliente['id'] ?>">
                                        <?= $cliente['activo'] ? 'Activo' : 'Inactivo' ?>
                                    </label>
                                </div>
                            </td>
                            <td>
                                <a href="editar.php?id=<?= $cliente['id'] ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="historial.php?id=<?= $cliente['id'] ?>" class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-clock-history"></i>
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

<script>
function cambiarEstado(id, estado, tipo) {
    fetch(`../../includes/activar_usuario.php?id=${id}&estado=${estado}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Error en la respuesta del servidor');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Mostrar notificación de éxito con Toast
                const toast = new bootstrap.Toast(document.getElementById('liveToast'));
                document.getElementById('toastMessage').textContent = data.message;
                toast.show();
                
                // Actualizar el texto del label
                const label = document.querySelector(`label[for="activo-${id}"]`);
                label.textContent = estado ? 'Activo' : 'Inactivo';
            } else {
                // Mostrar error
                alert(data.error || 'Error desconocido');
                // Revertir el cambio en el switch
                document.getElementById(`activo-${id}`).checked = !estado;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            // Revertir el cambio en el switch
            document.getElementById(`activo-${id}`).checked = !estado;
            alert('Error al comunicarse con el servidor');
        });
}
</script>

<!-- Toast para mostrar mensajes -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
    <div id="liveToast" class="toast hide" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header bg-success text-white">
            <strong class="me-auto">Éxito</strong>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body" id="toastMessage"></div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>