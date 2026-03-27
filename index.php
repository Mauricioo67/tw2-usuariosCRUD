<?php
/**
 * Nombre: johny mauricio mita gutierrez
 * Modificación: Verificación de estructura y flujo principal del CRUD de usuarios.
 * Fecha: 26/03/2026
 */
/**
 * Captura la acción de la URL (por defecto 'index').
 */
$action = $_GET['action'] ?? 'index';

/**
 * Captura el ID opcional de la URL.
 */
$id = $_GET['id'] ?? null;

/**
 * Enrutador principal: decide qué archivo de la carpeta 'views' cargar según la acción.
 */
switch ($action) {
    case 'create':
        // Carga el formulario para registrar un nuevo usuario
        require_once __DIR__ . '/views/form.php';
        break;
    
    case 'edit':
        // Carga el mismo formulario pero con datos cargados para editar
        require_once __DIR__ . '/views/form.php';
        break;
    
    case 'delete':
        // Carga la pantalla de confirmación de eliminación
        require_once __DIR__ . '/views/delete.php';
        break;
    
    case 'index':
    default:
        // Carga la lista principal de usuarios (vista por defecto)
        require_once __DIR__ . '/views/index.php';
        break;
}