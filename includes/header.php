<?php
/**
 * ============================================================================
 * ENCABEZADO Y NAVEGACIÓN (header.php)
 * ============================================================================
 * Esta plantilla define el <head>, los estilos CSS y la barra lateral de navegación.
 * Es 100% responsive: se adapta a computadoras, tablets y teléfonos móviles.
 */

// Esta línea asigna la ruta base relativa por defecto si no está definida
if (!isset($base_url)) {
    $base_url = "./";
}

// Esta línea asigna el título por defecto de la pestaña en el navegador
if (!isset($page_title)) {
    $page_title = "BookManager";
}

// Esta línea detecta qué página está activa para iluminar el menú correspondiente
if (!isset($active_page)) {
    $active_page = "inicio";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <!-- Esta línea define el juego de caracteres universal UTF-8 -->
    <meta charset="UTF-8">

    <!-- Esta línea asegura que el diseño sea totalmente responsivo en pantallas móviles y tablets -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Esta línea imprime el título dinámico de la página -->
    <title><?php echo htmlspecialchars($page_title); ?></title>
    
    <!-- Estas líneas cargan la tipografía moderna Plus Jakarta Sans desde Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Esta línea carga el framework Bootstrap 5 para el sistema de cuadrículas responsivas -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Esta línea carga los íconos de Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <!-- Este bloque contiene todos los estilos visuales modernos y reglas responsivas -->
    <style>
        :root {
            --font-main: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            --bg-app: #f8fafc;
            --bg-surface: #ffffff;
            --border-subtle: #e2e8f0;
            --border-hover: #cbd5e1;
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --text-muted: #94a3b8;
            --accent: #4f46e5;
            --sidebar-bg: #0b0f19;
            --sidebar-text: #94a3b8;
        }

        /* Esta regla aplica la tipografía general y el fondo a todo el cuerpo */
        body {
            font-family: var(--font-main);
            background-color: var(--bg-app);
            color: var(--text-primary);
            letter-spacing: -0.01em;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* Esta regla organiza el layout con barra lateral a la izquierda y contenido a la derecha */
        #app-layout {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* Esta regla define el ancho y color del menú lateral en computadoras */
        #sidebar {
            width: 250px;
            min-width: 250px;
            background-color: var(--sidebar-bg);
            padding: 1.5rem 1.25rem;
            display: flex;
            flex-direction: column;
            z-index: 1050;
            transition: transform 0.25s ease-in-out;
        }

        /* Esta regla estiliza el logotipo de BookManager */
        .brand-wrapper {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding-bottom: 1.25rem;
            text-decoration: none !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            margin-bottom: 1.25rem;
        }

        .brand-icon {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 0.95rem;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.35);
        }

        .brand-name {
            font-size: 1.05rem;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -0.02em;
        }

        .nav-section-title {
            font-size: 0.68rem;
            text-transform: uppercase;
            font-weight: 700;
            color: #64748b;
            letter-spacing: 0.08em;
            padding: 0.5rem 0.5rem 0.25rem;
        }

        /* Esta regla quita los puntos de lista predeterminados del navegador */
        .sidebar-nav {
            list-style: none !important;
            padding: 0 !important;
            margin: 0 !important;
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }

        .sidebar-nav li {
            list-style: none !important;
        }

        /* Esta regla estiliza cada enlace del menú */
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.65rem 0.85rem;
            color: var(--sidebar-text) !important;
            text-decoration: none !important;
            font-size: 0.88rem;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.15s ease-in-out;
        }

        .sidebar-link i {
            font-size: 1rem;
            width: 18px;
            text-align: center;
            opacity: 0.8;
        }

        .sidebar-link:hover {
            color: #ffffff !important;
            background-color: rgba(255, 255, 255, 0.06);
            transform: translateX(3px);
        }

        /* Esta regla resalta la página actualmente abierta */
        .sidebar-link.active {
            color: #ffffff !important;
            background-color: rgba(255, 255, 255, 0.12);
            font-weight: 600;
        }

        .sidebar-link.active i {
            color: #818cf8;
            opacity: 1;
        }

        .sidebar-footer {
            margin-top: auto;
            padding-top: 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            font-size: 0.75rem;
            color: #64748b;
        }

        /* Esta regla define el contenedor de contenido principal */
        #main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
            background-color: var(--bg-app);
        }

        /* Esta regla estiliza la barra superior */
        .top-bar {
            background-color: #ffffff;
            border-bottom: 1px solid var(--border-subtle);
            padding: 0.75rem 1.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        /* Esta regla define el espaciado interior del contenido */
        .content-body {
            padding: 1.75rem;
            flex: 1;
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
        }

        /* Esta regla crea las tarjetas blancas limpias */
        .surface-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: 12px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.02);
            overflow: hidden;
            margin-bottom: 1.5rem;
        }

        .surface-header {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--border-subtle);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .surface-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0;
        }

        /* Esta regla define las tarjetas métricas (KPIs) */
        .kpi-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: 12px;
            padding: 1.25rem;
            height: 100%;
            transition: all 0.15s ease;
        }

        .kpi-card:hover {
            border-color: var(--border-hover);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
            transform: translateY(-2px);
        }

        .kpi-label {
            font-size: 0.72rem;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.05em;
            color: var(--text-muted);
            margin-bottom: 0.35rem;
        }

        .kpi-value {
            font-size: 1.65rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            color: var(--text-primary);
            line-height: 1.2;
        }

        /* Esta regla estiliza las tablas de datos minimalistas */
        .table-minimal {
            margin: 0;
            vertical-align: middle;
        }

        .table-minimal thead th {
            background: #f8fafc;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            font-weight: 700;
            color: var(--text-secondary);
            padding: 0.75rem 1rem;
            border-bottom: 1px solid var(--border-subtle);
            border-top: none;
            white-space: nowrap;
        }

        .table-minimal tbody td {
            padding: 0.85rem 1rem;
            border-bottom: 1px solid var(--border-subtle);
            font-size: 0.85rem;
            color: var(--text-primary);
        }

        .table-minimal tbody tr:last-child td {
            border-bottom: none;
        }

        .table-minimal tbody tr:hover {
            background-color: #fafbfc;
        }

        /* Esta regla estiliza los botones primarios oscuros */
        .btn-primary-action {
            background-color: #0f172a;
            color: #ffffff !important;
            font-weight: 600;
            font-size: 0.82rem;
            border: 1px solid #0f172a;
            border-radius: 8px;
            padding: 0.45rem 0.85rem;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            text-decoration: none !important;
            transition: all 0.15s ease;
            white-space: nowrap;
        }

        .btn-primary-action:hover {
            background-color: #334155;
            border-color: #334155;
        }

        /* Esta regla estiliza los botones secundarios claros */
        .btn-secondary-action {
            background-color: #ffffff;
            color: var(--text-primary) !important;
            font-weight: 600;
            font-size: 0.82rem;
            border: 1px solid var(--border-subtle);
            border-radius: 8px;
            padding: 0.45rem 0.85rem;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            text-decoration: none !important;
            transition: all 0.15s ease;
            white-space: nowrap;
        }

        .btn-secondary-action:hover {
            background-color: #f8fafc;
            border-color: var(--border-hover);
        }

        /* Esta regla estiliza los botones pequeños de acciones (editar/eliminar) */
        .btn-icon-action {
            width: 30px;
            height: 30px;
            border-radius: 6px;
            border: 1px solid var(--border-subtle);
            background: #ffffff;
            color: var(--text-secondary) !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none !important;
            font-size: 0.8rem;
            transition: all 0.15s ease;
        }

        .btn-icon-action:hover {
            background: #f1f5f9;
            color: var(--text-primary) !important;
        }

        .btn-icon-action.danger:hover {
            background: #fee2e2;
            border-color: #fca5a5;
            color: #b91c1c !important;
        }

        /* Esta regla crea insignias tipo píldora */
        .pill-badge {
            display: inline-block;
            padding: 0.2rem 0.55rem;
            border-radius: 9999px;
            font-size: 0.72rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .pill-badge.slate {
            background: #f1f5f9;
            color: #475569;
        }

        .pill-badge.emerald {
            background: #ecfdf5;
            color: #065f46;
        }

        /* Esta regla crea una portada cuadrada minimalista con las iniciales del libro */
        .book-cover-badge {
            width: 32px;
            height: 42px;
            background: linear-gradient(145deg, #1e293b, #0f172a);
            color: #ffffff;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.72rem;
            flex-shrink: 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        /* Reglas de formulario */
        .minimal-form-group {
            margin-bottom: 1.15rem;
        }

        .minimal-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 0.35rem;
        }

        .minimal-input, .minimal-select, .minimal-textarea {
            width: 100%;
            padding: 0.6rem 0.85rem;
            font-size: 0.88rem;
            font-family: inherit;
            color: var(--text-primary);
            background-color: #ffffff;
            border: 1px solid var(--border-subtle);
            border-radius: 8px;
            outline: none;
            transition: all 0.15s ease;
        }

        .minimal-input:focus, .minimal-select:focus, .minimal-textarea:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .minimal-input[readonly] {
            background-color: #f8fafc;
            color: #64748b;
        }

        /* Innovación: buscador de tabla */
        .table-search-input {
            max-width: 260px;
            padding: 0.35rem 0.75rem;
            font-size: 0.82rem;
            border-radius: 8px;
            border: 1px solid var(--border-subtle);
            outline: none;
        }

        .table-search-input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.1);
        }

        /* ============================================================
           REGLAS RESPONSIVE (Móviles, Tablets y Laptops)
           ============================================================ */
        @media (max-width: 991.98px) {
            #sidebar {
                position: fixed;
                top: 0;
                left: 0;
                height: 100vh;
                transform: translateX(-100%);
                box-shadow: 0 0 20px rgba(0,0,0,0.3);
            }
            #sidebar.open {
                transform: translateX(0);
            }
            .sidebar-backdrop {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, 0.5);
                z-index: 1040;
            }
            .sidebar-backdrop.active {
                display: block;
            }
            .top-bar {
                padding: 0.65rem 1rem;
            }
            .content-body {
                padding: 1.25rem 0.85rem;
            }
        }
    </style>
</head>
<body>
    <!-- Capa oscura de fondo al abrir el menú en teléfonos -->
    <div class="sidebar-backdrop" id="backdrop"></div>

    <div id="app-layout">
        <!-- Barra lateral (Sidebar) -->
        <aside id="sidebar">
            <!-- Esta línea es el enlace de la marca que lleva al inicio -->
            <a href="<?php echo $base_url; ?>index.php" class="brand-wrapper">
                <div class="brand-icon">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
                <span class="brand-name">BookManager</span>
            </a>

            <!-- Esta línea imprime el subtítulo de la sección -->
            <div class="nav-section-title">Navegación</div>

            <!-- Esta lista contiene los tres módulos principales solicitados en la rúbrica -->
            <ul class="sidebar-nav">
                <li>
                    <!-- Esta línea enlaza al Dashboard principal -->
                    <a class="sidebar-link <?php echo ($active_page === 'inicio') ? 'active' : ''; ?>" href="<?php echo $base_url; ?>index.php">
                        <i class="fa-solid fa-chart-pie"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <!-- Esta línea enlaza al CRUD de Tiendas (Semana 1) -->
                    <a class="sidebar-link <?php echo ($active_page === 'tiendas') ? 'active' : ''; ?>" href="<?php echo $base_url; ?>views/tiendas/index.php">
                        <i class="fa-solid fa-shop"></i>
                        <span>Tiendas</span>
                    </a>
                </li>
                <li>
                    <!-- Esta línea enlaza al CRUD de Títulos / Libros (Semana 2) -->
                    <a class="sidebar-link <?php echo ($active_page === 'titulos') ? 'active' : ''; ?>" href="<?php echo $base_url; ?>views/titulos/index.php">
                        <i class="fa-solid fa-book-bookmark"></i>
                        <span>Títulos (Libros)</span>
                    </a>
                </li>
            </ul>

            <!-- Esta línea muestra el pie de la barra lateral -->
            <div class="sidebar-footer">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-circle p-1"></span>
                    <span>Sistema Operativo</span>
                </div>
            </div>
        </aside>

        <!-- Contenedor del contenido principal -->
        <div id="main-wrapper">
            <!-- Barra superior con botón de menú para móviles -->
            <header class="top-bar">
                <div class="d-flex align-items-center gap-3">
                    <!-- Este botón abre el menú en pantallas pequeñas (móviles) -->
                    <button class="btn btn-sm btn-light border d-lg-none" id="mobileMenuBtn" aria-label="Abrir Menú">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <!-- Esta línea indica qué sección estás viendo -->
                    <span class="text-secondary small fw-medium">
                        <?php 
                        if ($active_page === 'inicio') echo "Panel de Control";
                        elseif ($active_page === 'tiendas') echo "Red de Tiendas";
                        elseif ($active_page === 'titulos') echo "Inventario de Libros";
                        ?>
                    </span>
                </div>

                <!-- Botones de acceso directo rápido -->
                <div class="d-flex align-items-center gap-2">
                    <a href="<?php echo $base_url; ?>views/titulos/crear.php" class="btn-primary-action">
                        <i class="fa-solid fa-plus fa-xs"></i>
                        <span class="d-none d-sm-inline">Nuevo Libro</span>
                    </a>
                    <a href="<?php echo $base_url; ?>views/tiendas/crear.php" class="btn-secondary-action">
                        <i class="fa-solid fa-plus fa-xs"></i>
                        <span class="d-none d-sm-inline">Nueva Tienda</span>
                    </a>
                </div>
            </header>

            <!-- Cuerpo del contenido dinámico -->
            <main class="content-body">
