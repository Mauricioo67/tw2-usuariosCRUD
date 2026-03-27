<?php
/**
 * Nombre: johny mauricio mita gutierrez
 * Modificación: Mejora de interfaz (Glassmorphism) y visualización de lista de usuarios.
 * Fecha: 26/03/2026
 */
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/header.php'; ?>

<div class="glass-panel">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">Lista de Usuarios</h2>
            <p class="text-secondary small mb-0">Administra los registros de la plataforma</p>
        </div>
        <a href="?action=create" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>Nuevo Usuario
        </a>
    </div>

    <!-- Bloque para mostrar mensajes de éxito según la acción realizada -->
    <?php if (isset($_GET['msg'])): ?>
        <?php $msg = htmlspecialchars($_GET['msg']); ?>
        <div class="alert alert-success border-0 bg-success bg-opacity-10 text-success mb-4 py-3">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?php if ($msg === 'created'): ?>
                Usuario creado exitosamente.
            <?php elseif ($msg === 'updated'): ?>
                Usuario actualizado exitosamente.
            <?php elseif ($msg === 'deleted'): ?>
                Usuario eliminado exitosamente.
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <!-- Tabla con ID para inicialización de DataTables -->
        <table id="usuariosTable" class="table align-middle w-100">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre y Apellido</th>
                    <th>Correo Electrónico</th>
                    <th>Celular</th>
                    <th>Fecha Registro</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Instancia el modelo y obtiene la lista completa de usuarios
                $usuario = new Usuario();
                $usuarios = $usuario->getAll();
                ?>
                <?php if (empty($usuarios)): ?>
                    <!-- Caso: No hay usuarios en la base de datos -->
                    <tr>
                        <td colspan="6" class="text-center py-5 text-secondary">
                            <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                            No hay usuarios registrados en este momento.
                        </td>
                    </tr>
                <?php else: ?>
                    <!-- Bucle para recorrer y mostrar cada usuario encontrado -->
                    <?php foreach ($usuarios as $u): ?>
                        <tr>
                            <td class="fw-bold">#<?= htmlspecialchars($u['id']) ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2 me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                        <?= strtoupper(substr($u['nombre'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div class="fw-semibold"><?= htmlspecialchars($u['nombre'] . ' ' . $u['apellido']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="text-secondary">
                                    <i class="bi bi-envelope me-1"></i><?= htmlspecialchars($u['correo']) ?>
                                </span>
                            </td>
                            <td>
                                <?= $u['celular'] ? '<i class="bi bi-phone me-1"></i>' . htmlspecialchars($u['celular']) : '<span class="text-muted small">N/A</span>' ?>
                            </td>
                            <td class="text-secondary small">
                                <?= htmlspecialchars(date('d M, Y', strtotime($u['creado_en']))) ?>
                            </td>
                            <td class="text-end">
                                <a href="?action=edit&id=<?= $u['id'] ?>" class="btn btn-sm btn-warning me-2" title="Editar">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="?action=delete&id=<?= $u['id'] ?>" class="btn btn-sm btn-danger" title="Eliminar">
                                    <i class="bi bi-trash3"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Script de inicialización de DataTables -->
<script>
$(document).ready(function() {
    $('#usuariosTable').DataTable({
        responsive: true,
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json',
            searchPlaceholder: "Buscar usuario...",
            zeroRecords: "No se encontraron resultados",
            infoEmpty: "Mostrando 0 de 0 registros"
        },
        order: [[0, 'desc']], // Ordenar por ID descendente por defecto
        pageLength: 10,
        dom: '<"d-flex justify-content-between align-items-center mb-0"fl>rt<"d-flex justify-content-between align-items-center mt-3"ip>',
    });
});
</script>

<?php require_once __DIR__ . '/footer.php'; ?>