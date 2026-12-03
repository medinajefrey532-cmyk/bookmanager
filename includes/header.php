<?php
/**
 * ============================================================================
 * ENCABEZADO Y NAVEGACIÓN (header.php)
 * ============================================================================
 * @author Jefrey Encarnación - Matrícula: 100687695
 * Esta plantilla define la cabecera HTML, los estilos CSS y la barra lateral.
 */

// Esta condición asigna la ruta base por defecto si no fue definida por la vista
if (!isset($base_url)) {
    $base_url = "./";
}
// Esta condición asigna el título por defecto de la pestaña del navegador
if (!isset($page_title)) {
    $page_title = "BookManager";
}
// Esta condición define la sección activa del menú lateral
if (!isset($active_page)) {
    $active_page = "inicio";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Jefrey Encarnación - Matrícula 100687695">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style>
        :root {
            --font-main: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            --bg-app: #f8fafc;
            --bg-surface: #ffffff;
            --border-subtle: #e2e8f0;
            --border-hover: #cbd5e1;
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --text-muted: #64748b;
            --accent: #4f46e5;
            --sidebar-bg: #0b0f19;
            --sidebar-text: #cbd5e1;
        }

        /* Enlace de accesibilidad para saltar al contenido con teclado */
        .skip-link {
            position: absolute;
            top: -100px;
            left: 1rem;
            background: #0f172a;
            color: #ffffff !important;
            padding: 0.6rem 1rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            z-index: 2000;
            text-decoration: none;
            transition: top 0.15s ease;
        }
        .skip-link:focus {
            top: 0.75rem;
            outline: 2px solid #6366f1;
            outline-offset: 2px;
        }

        /* Indicador visible de foco para navegación por teclado */
        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible {
            outline: 2px solid var(--accent) !important;
            outline-offset: 2px;
        }

        body {
            font-family: var(--font-main);
            background-color: var(--bg-app);
            color: var(--text-primary);
            letter-spacing: -0.01em;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        #app-layout {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        #sidebar {
            width: 250px;
            min-width: 250px;
            background-color: var(--sidebar-bg);
            padding: 1.5rem 1.25rem;
            display: flex;
            flex-direction: column;
            z-index: 1070;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            transition: transform 0.25s ease-in-out;
        }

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

        #main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
            background-color: var(--bg-app);
        }

        .top-bar {
            background-color: #ffffff;
            border-bottom: 1px solid var(--border-subtle);
            padding: 0.75rem 1.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1060;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
        }

        .content-body {
            padding: 1.75rem;
            flex: 1;
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
        }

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
                flex-wrap: wrap;
                gap: 0.5rem;
            }
            .content-body {
                padding: 1.25rem 0.85rem;
            }
            .btn-icon-action {
                width: 38px;
                height: 38px;
                font-size: 0.9rem;
            }
        }

        @media (max-width: 575.98px) {
            .surface-header {
                flex-direction: column;
                align-items: stretch !important;
                gap: 0.65rem;
            }
            .table-search-input {
                max-width: 100%;
                width: 100%;
            }
            .top-bar .btn-primary-action,
            .top-bar .btn-secondary-action {
                padding: 0.4rem 0.65rem;
                font-size: 0.78rem;
            }
        }
    </style>
</head>
<body>
    <a href="#main-content" class="skip-link">Saltar al contenido principal</a>
    <div class="sidebar-backdrop" id="backdrop" aria-hidden="true"></div>

    <div id="app-layout">
        <aside id="sidebar" aria-label="Menú lateral de navegación">
            <a href="<?php echo $base_url; ?>index.php" class="brand-wrapper">
                <div class="brand-icon" aria-hidden="true">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
                <span class="brand-name">BookManager</span>
            </a>

            <div class="nav-section-title" id="nav-heading">Navegación</div>
            <nav aria-labelledby="nav-heading">
            <ul class="sidebar-nav">
                <li>
                    <a class="sidebar-link <?php echo ($active_page === 'inicio') ? 'active' : ''; ?>" href="<?php echo $base_url; ?>index.php" <?php echo ($active_page === 'inicio') ? 'aria-current="page"' : ''; ?>>
                        <i class="fa-solid fa-chart-pie" aria-hidden="true"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a class="sidebar-link <?php echo ($active_page === 'tiendas') ? 'active' : ''; ?>" href="<?php echo $base_url; ?>views/tiendas/index.php" <?php echo ($active_page === 'tiendas') ? 'aria-current="page"' : ''; ?>>
                        <i class="fa-solid fa-shop" aria-hidden="true"></i>
                        <span>Tiendas</span>
                    </a>
                </li>
                <li>
                    <a class="sidebar-link <?php echo ($active_page === 'titulos') ? 'active' : ''; ?>" href="<?php echo $base_url; ?>views/titulos/index.php" <?php echo ($active_page === 'titulos') ? 'aria-current="page"' : ''; ?>>
                        <i class="fa-solid fa-book-bookmark" aria-hidden="true"></i>
                        <span>Títulos (Libros)</span>
                    </a>
                </li>
                <li>
                    <a class="sidebar-link <?php echo ($active_page === 'autores') ? 'active' : ''; ?>" href="<?php echo $base_url; ?>views/autores/index.php" <?php echo ($active_page === 'autores') ? 'aria-current="page"' : ''; ?>>
                        <i class="fa-solid fa-feather-pointed" aria-hidden="true"></i>
                        <span>Autores</span>
                    </a>
                </li>
                <li>
                    <a class="sidebar-link <?php echo ($active_page === 'ventas') ? 'active' : ''; ?>" href="<?php echo $base_url; ?>views/ventas/crear.php" <?php echo ($active_page === 'ventas') ? 'aria-current="page"' : ''; ?>>
                        <i class="fa-solid fa-cart-shopping" aria-hidden="true"></i>
                        <span>Registrar Venta</span>
                    </a>
                </li>
            </ul>
            </nav>

            <div class="sidebar-footer">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-circle p-1" aria-hidden="true"></span>
                    <span>Sistema Operativo</span>
                </div>
                <div class="text-white-50" style="font-size: 0.72rem; line-height: 1.3;">
                    <strong class="text-light d-block">Jefrey Encarnación</strong>
                    <span>Matrícula: 100687695</span>
                </div>
            </div>
        </aside>

        <div id="main-wrapper">
            <header class="top-bar">
                <div class="d-flex align-items-center gap-2 gap-sm-3">
                    <button class="btn btn-sm btn-light border d-lg-none" id="mobileMenuBtn" type="button" aria-label="Abrir menú de navegación" aria-expanded="false" aria-controls="sidebar">
                        <i class="fa-solid fa-bars" aria-hidden="true"></i>
                    </button>
                    <span class="text-secondary small fw-medium">
                        <?php 
                        if ($active_page === 'inicio') echo "Panel de Control";
                        elseif ($active_page === 'tiendas') echo "Red de Tiendas";
                        elseif ($active_page === 'titulos') echo "Inventario de Libros";
                        elseif ($active_page === 'autores') echo "Directorio de Autores";
                        elseif ($active_page === 'ventas') echo "Ventas / Historial";
                        ?>
                    </span>
                </div>

                <div class="d-flex align-items-center flex-wrap gap-2">
                    <a href="<?php echo $base_url; ?>views/ventas/crear.php" class="btn-primary-action" title="Registrar una nueva venta" aria-label="Registrar una nueva venta">
                        <i class="fa-solid fa-cart-shopping fa-xs" aria-hidden="true"></i>
                        <span>+ Vender</span>
                    </a>
                    <a href="<?php echo $base_url; ?>views/titulos/crear.php" class="btn-secondary-action" title="Registrar un nuevo libro" aria-label="Registrar un nuevo libro">
                        <i class="fa-solid fa-book fa-xs" aria-hidden="true"></i>
                        <span>+ <span class="d-none d-sm-inline">Registrar </span>Libro</span>
                    </a>
                    <a href="<?php echo $base_url; ?>views/tiendas/crear.php" class="btn-secondary-action" title="Registrar una nueva tienda" aria-label="Registrar una nueva tienda">
                        <i class="fa-solid fa-store fa-xs" aria-hidden="true"></i>
                        <span>+ <span class="d-none d-sm-inline">Registrar </span>Tienda</span>
                    </a>
                </div>
            </header>

            <main id="main-content" class="content-body" tabindex="-1">
