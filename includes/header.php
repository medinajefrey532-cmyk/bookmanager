<?php
/**
 * Header y Navegación Principal - Minimalist SaaS Edition
 */
if (!isset($base_url)) {
    $base_url = "./";
}
if (!isset($page_title)) {
    $page_title = "BookManager";
}
if (!isset($active_page)) {
    $active_page = "inicio";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <!-- Estilos Inline (Garantiza cero problemas de caché) -->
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

        body {
            font-family: var(--font-main);
            background-color: var(--bg-app);
            color: var(--text-primary);
            letter-spacing: -0.01em;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* Layout Principal */
        #app-layout {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* Sidebar */
        #sidebar {
            width: 260px;
            min-width: 260px;
            background-color: var(--sidebar-bg);
            padding: 1.5rem 1.25rem;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .brand-wrapper {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding-bottom: 1.5rem;
            text-decoration: none !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            margin-bottom: 1.5rem;
        }

        .brand-icon {
            width: 34px;
            height: 34px;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 1rem;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.4);
        }

        .brand-name {
            font-size: 1.1rem;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -0.02em;
        }

        .nav-section-title {
            font-size: 0.7rem;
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
            padding: 0.7rem 0.9rem;
            color: var(--sidebar-text) !important;
            text-decoration: none !important;
            font-size: 0.9rem;
            font-weight: 500;
            border-radius: 9px;
            transition: all 0.15s ease-in-out;
        }

        .sidebar-link i {
            font-size: 1rem;
            width: 20px;
            text-align: center;
            opacity: 0.75;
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
            padding-top: 1.25rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            font-size: 0.75rem;
            color: #64748b;
        }

        /* Área de Contenido */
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
            padding: 0.85rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .content-body {
            padding: 2rem;
            flex: 1;
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
        }

        /* Superficies / Cards */
        .surface-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: 14px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.02);
            overflow: hidden;
            margin-bottom: 1.5rem;
        }

        .surface-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--border-subtle);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .surface-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0;
        }

        /* KPI Cards */
        .kpi-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: 14px;
            padding: 1.35rem 1.5rem;
            height: 100%;
            transition: all 0.15s ease;
        }

        .kpi-card:hover {
            border-color: var(--border-hover);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.04);
            transform: translateY(-2px);
        }

        .kpi-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.05em;
            color: var(--text-muted);
            margin-bottom: 0.4rem;
        }

        .kpi-value {
            font-size: 1.85rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            color: var(--text-primary);
            line-height: 1.2;
        }

        /* Tablas */
        .table-minimal {
            margin: 0;
            vertical-align: middle;
        }

        .table-minimal thead th {
            background: #f8fafc;
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            font-weight: 700;
            color: var(--text-secondary);
            padding: 0.85rem 1.25rem;
            border-bottom: 1px solid var(--border-subtle);
            border-top: none;
        }

        .table-minimal tbody td {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--border-subtle);
            font-size: 0.88rem;
            color: var(--text-primary);
        }

        .table-minimal tbody tr:last-child td {
            border-bottom: none;
        }

        .table-minimal tbody tr:hover {
            background-color: #fafbfc;
        }

        /* Botones */
        .btn-primary-action {
            background-color: #0f172a;
            color: #ffffff !important;
            font-weight: 600;
            font-size: 0.86rem;
            border: 1px solid #0f172a;
            border-radius: 8px;
            padding: 0.5rem 1rem;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            text-decoration: none !important;
            transition: all 0.15s ease;
        }

        .btn-primary-action:hover {
            background-color: #334155;
            border-color: #334155;
            color: #ffffff !important;
        }

        .btn-secondary-action {
            background-color: #ffffff;
            color: var(--text-primary) !important;
            font-weight: 600;
            font-size: 0.86rem;
            border: 1px solid var(--border-subtle);
            border-radius: 8px;
            padding: 0.5rem 0.95rem;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            text-decoration: none !important;
            transition: all 0.15s ease;
        }

        .btn-secondary-action:hover {
            background-color: #f8fafc;
            border-color: var(--border-hover);
        }

        .btn-icon-action {
            width: 32px;
            height: 32px;
            border-radius: 7px;
            border: 1px solid var(--border-subtle);
            background: #ffffff;
            color: var(--text-secondary) !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none !important;
            font-size: 0.85rem;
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
            padding: 0.25rem 0.65rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .pill-badge.slate {
            background: #f1f5f9;
            color: #475569;
        }

        .book-cover-badge {
            width: 34px;
            height: 44px;
            background: linear-gradient(145deg, #1e293b, #0f172a);
            color: #ffffff;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.75rem;
            flex-shrink: 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.12);
        }

        .minimal-form-group {
            margin-bottom: 1.25rem;
        }

        .minimal-label {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 0.4rem;
        }

        .minimal-input, .minimal-select, .minimal-textarea {
            width: 100%;
            padding: 0.65rem 0.9rem;
            font-size: 0.9rem;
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

        @media (max-width: 991.98px) {
            #app-layout {
                flex-direction: column;
            }
            #sidebar {
                width: 100%;
                min-width: 100%;
                padding: 1rem 1.25rem;
            }
            .sidebar-nav {
                flex-direction: row;
                flex-wrap: wrap;
                gap: 0.5rem;
            }
            .sidebar-footer {
                display: none;
            }
            .top-bar {
                padding: 0.75rem 1.25rem;
            }
            .content-body {
                padding: 1.25rem 1rem;
            }
        }
    </style>
</head>
<body>
    <div id="app-layout">
        <!-- Sidebar Minimalista -->
        <aside id="sidebar">
            <a href="<?php echo $base_url; ?>index.php" class="brand-wrapper">
                <div class="brand-icon">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
                <span class="brand-name">BookManager</span>
            </a>

            <div class="nav-section-title">Navegación</div>
            <ul class="sidebar-nav">
                <li>
                    <a class="sidebar-link <?php echo ($active_page === 'inicio') ? 'active' : ''; ?>" href="<?php echo $base_url; ?>index.php">
                        <i class="fa-solid fa-chart-pie"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a class="sidebar-link <?php echo ($active_page === 'tiendas') ? 'active' : ''; ?>" href="<?php echo $base_url; ?>views/tiendas/index.php">
                        <i class="fa-solid fa-shop"></i>
                        <span>Tiendas</span>
                    </a>
                </li>
                <li>
                    <a class="sidebar-link <?php echo ($active_page === 'titulos') ? 'active' : ''; ?>" href="<?php echo $base_url; ?>views/titulos/index.php">
                        <i class="fa-solid fa-book-bookmark"></i>
                        <span>Títulos (Libros)</span>
                    </a>
                </li>
            </ul>

            <div class="sidebar-footer">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-circle p-1"></span>
                    <span>Sistema Operativo</span>
                </div>
            </div>
        </aside>

        <!-- Contenedor Principal -->
        <div id="main-wrapper">
            <!-- Barra Superior Minimalista -->
            <header class="top-bar">
                <div>
                    <span class="text-secondary small fw-medium">
                        <?php 
                        if ($active_page === 'inicio') echo "Panel Principal";
                        elseif ($active_page === 'tiendas') echo "Red de Distribución / Tiendas";
                        elseif ($active_page === 'titulos') echo "Inventario / Títulos";
                        ?>
                    </span>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <a href="<?php echo $base_url; ?>views/titulos/crear.php" class="btn-primary-action">
                        <i class="fa-solid fa-plus fa-xs"></i>
                        <span>Nuevo Libro</span>
                    </a>
                    <a href="<?php echo $base_url; ?>views/tiendas/crear.php" class="btn-secondary-action">
                        <i class="fa-solid fa-plus fa-xs"></i>
                        <span>Nueva Tienda</span>
                    </a>
                </div>
            </header>

            <!-- Cuerpo del Contenido -->
            <main class="content-body">
