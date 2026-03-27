<?php
/**
 * Nombre: johny mauricio mita gutierrez
 * Modificación: Mejora de interfaz (Glassmorphism) y lógica de formulario de edición/creación.
 * Fecha: 26/03/2026
 */
require_once __DIR__ . '/../models/Usuario.php';

// Detecta si se está en modo edición mediante el ID en la URL
$isEdit = isset($_GET['id']);
$usuario = null;
$error = null;

if ($isEdit) {
    // Busca los datos del usuario actual para precargar el formulario
    $usuarioModel = new Usuario();
    $usuario = $usuarioModel->getById((int)$_GET['id']);
    // Redirige si el ID no es válido
    if (!$usuario) {
        header('Location: index.php?msg=notfound');
        exit;
    }
}

// Procesa el envío del formulario (Método POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $celular = trim($_POST['celular'] ?? '') ?: null;

    if (empty($nombre) || empty($apellido) || empty($correo)) {
        $error = 'Todos los campos obligatorios deben ser completados.';
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        // Validación de formato de correo electrónico
        $error = 'El correo electrónico no es válido.';
    } else {
        $usuarioModel = new Usuario();
        
        if ($isEdit) {
            // Lógica de actualización (Editar)
            if ($usuarioModel->emailExists($correo, (int)$_GET['id'])) {
                $error = 'El correo ya está en uso por otro usuario.';
            } else {
                $usuarioModel->update((int)$_GET['id'], $nombre, $apellido, $correo, $celular);
                header('Location: index.php?msg=updated');
                exit;
            }
        } else {
            // Lógica de inserción (Nuevo)
            if ($usuarioModel->emailExists($correo)) {
                $error = 'El correo ya está registrado.';
            } else {
                $usuarioModel->create($nombre, $apellido, $correo, $celular);
                header('Location: index.php?msg=created');
                exit;
            }
        }
    }
}
?>
<?php require_once __DIR__ . '/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="glass-panel">
            <div class="mb-4">
                <h2 class="mb-1"><?= $isEdit ? 'Editar Usuario' : 'Nuevo Usuario' ?></h2>
                <p class="text-secondary small">Completa la información del perfil del usuario</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger mb-4 py-3">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="row g-4">
                <div class="col-md-6 text-start">
                    <label for="nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0 border-glass text-secondary">
                            <i class="bi bi-person"></i>
                        </span>
                        <input type="text" class="form-control border-start-0" id="nombre" name="nombre" 
                               placeholder="Ej. Juan" value="<?= $usuario ? htmlspecialchars($usuario['nombre']) : '' ?>" required>
                    </div>
                </div>
                <div class="col-md-6 text-start">
                    <label for="apellido" class="form-label">Apellido <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0 border-glass text-secondary">
                            <i class="bi bi-person-badge"></i>
                        </span>
                        <input type="text" class="form-control border-start-0" id="apellido" name="apellido" 
                               placeholder="Ej. Pérez" value="<?= $usuario ? htmlspecialchars($usuario['apellido']) : '' ?>" required>
                    </div>
                </div>
                <div class="col-md-6 text-start">
                    <label for="correo" class="form-label">Correo Electrónico <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0 border-glass text-secondary">
                            <i class="bi bi-envelope"></i>
                        </span>
                        <input type="email" class="form-control border-start-0" id="correo" name="correo" 
                               placeholder="correo@ejemplo.com" value="<?= $usuario ? htmlspecialchars($usuario['correo']) : '' ?>" required>
                    </div>
                </div>
                <div class="col-md-6 text-start">
                    <label for="celular" class="form-label">Número de Celular</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0 border-glass text-secondary">
                            <i class="bi bi-phone"></i>
                        </span>
                        <input type="text" class="form-control border-start-0" id="celular" name="celular" 
                               placeholder="+591 ..." value="<?= $usuario ? htmlspecialchars($usuario['celular'] ?? '') : '' ?>">
                    </div>
                </div>
                <div class="col-12 mt-5">
                    <button type="submit" class="btn btn-primary px-4 py-2 me-3">
                        <i class="bi bi-save me-2"></i><?= $isEdit ? 'Actualizar Registro' : 'Crear Usuario' ?>
                    </button>
                    <a href="index.php" class="btn btn-outline-secondary border-0 text-secondary">
                        <i class="bi bi-x-lg me-2"></i>Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>