<?php
/**
 * Nombre: johny mauricio mita gutierrez
 * Modificación: Mejora de interfaz (Glassmorphism) y confirmación de eliminación de usuario.
 * Fecha: 26/03/2026
 */
require_once __DIR__ . '/../models/Usuario.php';

// Valida si el ID está presente para proceder con el borrado
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

// Obtiene el modelo y busca el usuario para confirmación visual
$usuarioModel = new Usuario();
$u = $usuarioModel->getById((int)$_GET['id']);

// Si el usuario no existe, redirige al listado
if (!$u) {
    header('Location: index.php?msg=notfound');
    exit;
}

// Ejecuta la eliminación si el usuario confirma mediante POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    $usuarioModel->delete((int)$_GET['id']);
    header('Location: index.php?msg=deleted');
    exit;
}
?>
<?php require_once __DIR__ . '/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="glass-panel text-center">
            <div class="mb-4">
                <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                    <i class="bi bi-exclamation-triangle fs-1"></i>
                </div>
                <h2 class="mb-2">Confirmar Eliminación</h2>
                <p class="text-secondary">¿Estás seguro de que deseas eliminar este registro? Esta acción no se puede deshacer.</p>
            </div>

            <div class="table-responsive mb-4">
                <table class="table table-sm text-start">
                    <tbody>
                        <tr>
                            <td class="text-secondary border-0 ps-0">Nombre:</td>
                            <td class="fw-bold border-0 text-end pe-0"><?= htmlspecialchars($u['nombre'] . ' ' . $u['apellido']) ?></td>
                        </tr>
                        <tr>
                            <td class="text-secondary border-0 ps-0">Correo:</td>
                            <td class="fw-bold border-0 text-end pe-0"><?= htmlspecialchars($u['correo']) ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <form method="POST" class="d-flex justify-content-center gap-3">
                <button type="submit" name="confirm_delete" value="1" class="btn btn-danger px-4">
                    <i class="bi bi-trash3 me-2"></i>Eliminar Definitivamente
                </button>
                <a href="index.php" class="btn btn-outline-secondary border-0 text-secondary">
                    Cancelar
                </a>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>