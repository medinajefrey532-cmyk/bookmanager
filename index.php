<?php
/**
 * ============================================================================
 * DASHBOARD PRINCIPAL (index.php)
 * ============================================================================
 * Esta página centraliza las métricas clave de la librería, muestra los libros
 * en catálogo, las sucursales y el historial en vivo de transacciones de ventas.
 */

// Estas líneas activan la visualización de errores para máxima estabilidad
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Esta línea incluye la clase de conexión a la base de datos
require_once __DIR__ . '/config/database.php';

// Esta línea incluye el modelo de Tiendas
require_once __DIR__ . '/models/Tienda.php';

// Esta línea incluye el modelo de Títulos (Libros)
require_once __DIR__ . '/models/Titulo.php';

// Esta línea incluye el modelo de Publicadores (Editoriales)
require_once __DIR__ . '/models/Publicador.php';

// Esta línea incluye el modelo de Ventas (Historial de transacciones)
require_once __DIR__ . '/models/Venta.php';

// Esta línea crea una nueva instancia de la clase Database
$database = new Database();

// Esta línea obtiene la conexión activa PDO con MySQL
$db = $database->getConnection();

// Estas líneas inicializan los modelos pasándoles la conexión PDO
$tiendaModel = new Tienda($db);
$tituloModel = new Titulo($db);
$pubModel    = new Publicador($db);
$ventaModel  = new Venta($db);

// ============================================================================
// OBTENCIÓN DE MÉTRICAS (¿De dónde salen estos números?)
// ============================================================================

// Esta línea consulta el conteo total de tiendas registradas
$totalTiendas = $tiendaModel->count();

// Esta línea consulta el conteo total de libros en catálogo
$totalTitulos = $tituloModel->count();

// Esta línea consulta la cantidad de editoriales registradas
$totalEditoriales = $pubModel->count();

// Esta línea calcula las ventas anuales acumuladas (SELECT SUM(ventas_anuales) FROM titulos)
// ¿De dónde sale? De sumar todas las copias vendidas registradas en cada libro del inventario
$totalVentas = $tituloModel->totalVentas();

// Esta línea calcula el dinero total bruto generado multiplicando (precio * ventas_anuales)
$totalIngresos = $tituloModel->totalIngresos();

// Esta línea calcula el precio promedio por ejemplar
$precioPromedio = $tituloModel->avgPrecio();

// Esta línea obtiene la lista de libros ordenada para la tabla del dashboard
$libros = $tituloModel->getAll();

// Esta línea obtiene la lista de sucursales para la tabla del dashboard
$tiendas = $tiendaModel->getAll();

// Esta línea obtiene las últimas transacciones individuales del historial de ventas
$ventasRecientes = $ventaModel->getRecientes(6);

// Estas variables definen el título de la página, la sección activa y la ruta base
$page_title = "Dashboard - BookManager";
$active_page = "inicio";
$base_url = "./";

// Esta línea incluye el encabezado visual con estilos y barra de navegación
require_once __DIR__ . '/includes/header.php';
?>

<!-- Encabezado de la página -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-1">Panel de Control</h1>
        <p class="text-secondary small mb-0">Métricas en tiempo real del inventario, ventas y sucursales.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <!-- Innovación: Botón rápido para registrar venta directa -->
        <a href="views/ventas/crear.php" class="btn-primary-action">
            <i class="fa-solid fa-cart-shopping fa-xs"></i>
            <span>+ Registrar Venta</span>
        </a>
    </div>
</div>

<!-- Alerta de éxito al registrar una venta -->
<?php if (isset($_GET['msg']) && $_GET['msg'] === 'venta_registrada'): ?>
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
        <i class="fa-solid fa-circle-check me-2"></i> ¡Venta registrada exitosamente! Se sumó al acumulador del libro y quedó guardada en el historial.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- ========================================================================
     TARJETAS DE MÉTRICAS (KPIs)
     Totalmente responsivas: 1 columna en móviles, 2 en tablets, 4 en PCs
     ======================================================================== -->
<div class="row g-3 mb-4">
    <!-- Card 1: Cantidad de Libros -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card">
            <div class="kpi-label">Catálogo de Libros</div>
            <div class="kpi-value"><?php echo $totalTitulos; ?></div>
            <small class="text-secondary opacity-75 mt-1 d-block"><?php echo $totalEditoriales; ?> editoriales asociadas</small>
        </div>
    </div>

    <!-- Card 2: Tiendas Activas -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card">
            <div class="kpi-label">Tiendas Activas</div>
            <div class="kpi-value"><?php echo $totalTiendas; ?></div>
            <small class="text-secondary opacity-75 mt-1 d-block">Puntos de distribución</small>
        </div>
    </div>

    <!-- Card 3: Unidades Vendidas -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card">
            <div class="kpi-label">Copias Vendidas</div>
            <div class="kpi-value"><?php echo number_format($totalVentas); ?></div>
            <small class="text-secondary opacity-75 mt-1 d-block">Unidades acumuladas</small>
        </div>
    </div>

    <!-- Card 4: Facturación Total (Innovación) -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card">
            <div class="kpi-label">Facturación Estimada</div>
            <div class="kpi-value text-success">$<?php echo number_format($totalIngresos, 2); ?></div>
            <small class="text-secondary opacity-75 mt-1 d-block">Promedio: $<?php echo number_format($precioPromedio, 2); ?> / libro</small>
        </div>
    </div>
</div>

<!-- ========================================================================
     HISTORIAL DE VENTAS RECIENTES (INNOVACIÓN REQUERIDA)
     ======================================================================== -->
<div class="surface-card mb-4">
    <div class="surface-header">
        <div>
            <h2 class="surface-title"><i class="fa-solid fa-clock-rotate-left me-2 text-primary"></i> Historial de Ventas Recientes</h2>
            <small class="text-muted">Registro de transacciones donde cada venta suma automáticamente al libro correspondiente.</small>
        </div>
        <a href="views/ventas/crear.php" class="btn-primary-action py-1 px-3 small">
            <i class="fa-solid fa-plus fa-xs"></i> Nueva Venta
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-minimal align-middle">
            <thead>
                <tr>
                    <th>Fecha / Hora</th>
                    <th>Libro Vendido</th>
                    <th>Sucursal (Tienda)</th>
                    <th>Cantidad</th>
                    <th>Total</th>
                    <th>Notas</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($ventasRecientes)): ?>
                    <?php foreach ($ventasRecientes as $vr): ?>
                        <tr>
                            <td class="text-muted small">
                                <i class="fa-regular fa-clock me-1"></i>
                                <?php echo date('d/m/Y H:i', strtotime($vr['fecha_venta'])); ?>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark"><?php echo htmlspecialchars($vr['titulo']); ?></div>
                            </td>
                            <td>
                                <span class="text-secondary small">
                                    <i class="fa-solid fa-store me-1 text-muted"></i><?php echo htmlspecialchars($vr['nombre_tienda']); ?>
                                </span>
                            </td>
                            <td>
                                <span class="pill-badge emerald fw-bold">+<?php echo number_format($vr['cantidad']); ?> u.</span>
                            </td>
                            <td class="fw-bold text-success">
                                $<?php echo number_format($vr['total'], 2); ?>
                            </td>
                            <td class="small text-muted">
                                <?php echo htmlspecialchars($vr['notas'] ?: '—'); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No hay transacciones registradas aún.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ========================================================================
     TABLAS DE INVENTARIO Y SUCURSALES
     ======================================================================== -->
<div class="row g-4">
    <!-- Tabla 1: Inventario de Libros -->
    <div class="col-12 col-lg-7">
        <div class="surface-card">
            <div class="surface-header">
                <h2 class="surface-title">Libros en Inventario</h2>
                <div class="d-flex align-items-center gap-2">
                    <input type="text" class="table-search-input" placeholder="Buscar libro..." data-table-search="#tablaLibrosDashboard">
                    <a href="views/titulos/index.php" class="btn-secondary-action py-1 px-2 small">Ver catálogo</a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-minimal align-middle" id="tablaLibrosDashboard">
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Género</th>
                            <th>Editorial</th>
                            <th>Precio</th>
                            <th class="text-end">Historial / Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($libros)): ?>
                            <?php foreach (array_slice($libros, 0, 6) as $l): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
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
                                        <div class="d-inline-flex gap-1">
                                            <a href="views/titulos/historial.php?id=<?php echo urlencode($l['id_titulo']); ?>" class="btn-icon-action" title="Ver historial de ventas de este libro">
                                                <i class="fa-solid fa-clock-rotate-left"></i>
                                            </a>
                                            <a href="views/ventas/crear.php?libro=<?php echo urlencode($l['id_titulo']); ?>" class="btn-icon-action text-success" title="Registrar venta de este libro">
                                                <i class="fa-solid fa-cart-plus"></i>
                                            </a>
                                            <a href="views/titulos/editar.php?id=<?php echo urlencode($l['id_titulo']); ?>" class="btn-icon-action" title="Editar">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                        </div>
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

    <!-- Tabla 2: Red de Sucursales -->
    <div class="col-12 col-lg-5">
        <div class="surface-card">
            <div class="surface-header">
                <h2 class="surface-title">Red de Sucursales</h2>
                <div class="d-flex align-items-center gap-2">
                    <input type="text" class="table-search-input" placeholder="Buscar tienda..." data-table-search="#tablaTiendasDashboard">
                    <a href="views/tiendas/index.php" class="btn-secondary-action py-1 px-2 small">Ver todas</a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-minimal align-middle" id="tablaTiendasDashboard">
                    <thead>
                        <tr>
                            <th>Sucursal</th>
                            <th>Ubicación</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($tiendas)): ?>
                            <?php foreach (array_slice($tiendas, 0, 6) as $t): ?>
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
                                        <div class="d-inline-flex gap-1">
                                            <a href="views/tiendas/historial.php?id=<?php echo urlencode($t['id_tienda']); ?>" class="btn-icon-action" title="Ver historial de ventas de esta tienda">
                                                <i class="fa-solid fa-clock-rotate-left"></i>
                                            </a>
                                            <a href="views/ventas/crear.php?tienda=<?php echo urlencode($t['id_tienda']); ?>" class="btn-icon-action text-success" title="Registrar venta en esta tienda">
                                                <i class="fa-solid fa-cart-plus"></i>
                                            </a>
                                            <a href="views/tiendas/editar.php?id=<?php echo urlencode($t['id_tienda']); ?>" class="btn-icon-action" title="Editar">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                        </div>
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
