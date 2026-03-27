<!--
  Nombre: johny mauricio mita gutierrez
  Modificación: Verificación de cabecera y estilos base del proyecto.
  Fecha: 26/03/2026
-->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Usuarios</title>
    <!-- Carga de los estilos de Bootstrap 5 desde CDN para el diseño responsive -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Carga de Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Carga de estilos de DataTables v1.13 con integración Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <!-- Carga de estilos personalizados (Midnight Theme) -->
    <link rel="stylesheet" href="css/style.css">
    
    <!-- Scripts Base (jQuery + Bootstrap + DataTables) -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
</head>
<body>
    <!-- Barra de navegación superior con efecto Glassmorphism -->
    <nav class="navbar navbar-expand-lg border-bottom border-light border-opacity-10 mb-5 sticky-top">
        <div class="container">
            <span class="navbar-brand mb-0 h1 fw-bold">
                <i class="bi bi-people-fill me-2"></i>Gestión Usuarios
            </span>
        </div>
    </nav>
    <!-- Contenedor principal de la aplicación -->
    <div class="container pb-5">