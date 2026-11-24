<?php
/**
 * Dashboard Principal - Minimalist Edition
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';
require_once __DIR__ . '/models/Publicador.php';

$database = new Database();
$db = $database->getConnection();

$tiendaModel = new Tienda($db);
$tituloModel = new Titulo($db);
$pubModel = new Publicador($db);

$totalTiendas = $tiendaModel->count();
$totalTitulos = $tituloModel->count();
$totalEditoriales = $pubModel->count();
$totalVentas = $tituloModel->totalVentas();
$precioPromedio = $tituloModel->avgPrecio();

$libros = $tituloModel->getAll();
$tiendas = $tiendaModel->getAll();

$page_title = "Dashboard - BookManager";
$active_page = "inicio";
$base_url = "./";

require_once __DIR__ . '/includes/header.php';
?>

<!-- Encabezado de la página -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-1">Panel de Control</h1>
        <p class="text-secondary small mb-0">Resumen general del catálogo y de la red de tiendas.</p>
    </div>
</div>

<!-- Tarjetas de Métricas (KPIs) -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="kpi-card">
            <div class="kpi-label">Títulos de Libros</div>
            <div class="kpi-value"><?php echo $totalTitulos; ?></div>
            <small class="text-secondary opacity-75 mt-1 d-block"><?php echo $totalEditoriales; ?> editoriales</small>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="kpi-card">
            <div class="kpi-label">Tiendas Activas</div>
            <div class="kpi-value"><?php echo $totalTiendas; ?></div>
            <small class="text-secondary opacity-75 mt-1 d-block">Puntos de venta</small>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="kpi-card">
            <div class="kpi-label">Ventas Totales</div>
            <div class="kpi-value"><?php echo number_format($totalVentas); ?></div>
            <small class="text-secondary opacity-75 mt-1 d-block">Unidades distribuidas</small>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="kpi-card">
            <div class="kpi-label">Precio Promedio</div>
            <div class="kpi-value">$<?php echo number_format($precioPromedio, 2); ?></div>
            <small class="text-secondary opacity-75 mt-1 d-block">Por ejemplar</small>
        </div>
    </div>
</div>

<!-- Sección de Tablas Principales -->
<div class="row g-4">
    <!-- Tabla de Libros Recientes -->
    <div class="col-lg-7">
        <div class="surface-card">
            <div class="surface-header">
                <h2 class="surface-title">Libros en Inventario</h2>
                <a href="views/titulos/index.php" class="btn-secondary-action py-1 px-2 small">Ver catálogo completo</a>
            </div>
            <div class="table-responsive">
                <table class="table table-minimal align-middle">
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Género</th>
                            <th>Editorial</th>
                            <th>Precio</th>
                            <th class="text-end">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($libros)): ?>
                            <?php foreach (array_slice($libros, 0, 5) as $l): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="book-cover-badge">
                                                <?php echo htmlspecialchars(substr($l['titulo'], 0, 2)); ?>
                                            </div>
                                            <div>
                                                <div class="fw-semibold text-dark"><?php echo htmlspecialchars($l['titulo']); ?></div>
                                                <small class="text-muted font-monospace"><?php echo htmlspecialchars($l['id_titulo']); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="pill-badge slate"><?php echo htmlspecialchars($l['tipo']); ?></span>
                                    </td>
                                    <td class="text-secondary small">
                                        <?php echo htmlspecialchars($l['editorial']); ?>
                                    </td>
                                    <td class="fw-semibold text-dark">
                                        $<?php echo number_format((float)$l['precio'], 2); ?>
                                    </td>
                                    <td class="text-end">
                                        <a href="views/titulos/editar.php?id=<?php echo urlencode($l['id_titulo']); ?>" class="btn-icon-action" title="Editar">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">No hay libros registrados.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tabla de Tiendas -->
    <div class="col-lg-5">
        <div class="surface-card">
            <div class="surface-header">
                <h2 class="surface-title">Red de Tiendas</h2>
                <a href="views/tiendas/index.php" class="btn-secondary-action py-1 px-2 small">Ver todas</a>
            </div>
            <div class="table-responsive">
                <table class="table table-minimal align-middle">
                    <thead>
                        <tr>
                            <th>Sucursal</th>
                            <th>Ciudad</th>
                            <th class="text-end">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($tiendas)): ?>
                            <?php foreach (array_slice($tiendas, 0, 5) as $t): ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-dark"><?php echo htmlspecialchars($t['nombre_tienda']); ?></div>
                                        <small class="text-muted font-monospace"><?php echo htmlspecialchars($t['id_tienda']); ?></small>
                                    </td>
                                    <td class="text-secondary small">
                                        <i class="fa-solid fa-location-dot me-1 text-muted"></i>
                                        <?php echo htmlspecialchars($t['ciudad']); ?>
                                    </td>
                                    <td class="text-end">
                                        <a href="views/tiendas/editar.php?id=<?php echo urlencode($t['id_tienda']); ?>" class="btn-icon-action" title="Editar">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted">No hay tiendas registradas.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
