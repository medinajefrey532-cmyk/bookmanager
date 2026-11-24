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
    
    <!-- Bootstrap 5 Grid / Utilities -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <!-- Estilos Minimalistas -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/style.css">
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
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle">
                        <i class="fa-solid fa-bars"></i>
                    </button>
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
