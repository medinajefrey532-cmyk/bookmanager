<?php
/**
 * ============================================================================
 * DASHBOARD PRINCIPAL (index.php)
 * ============================================================================
 * @author Jefrey Encarnación - Matrícula: 100687695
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
$ventasRecientes = $ventaModel->getRecientes(15);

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
</div>

<!-- Alertas del sistema -->
<?php if (isset($_GET['msg']) && $_GET['msg'] === 'venta_registrada'): ?>
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
        <i class="fa-solid fa-circle-check me-2"></i> ¡Venta registrada exitosamente! Se sumó al acumulador del libro y quedó guardada en el historial.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'venta_eliminada'): ?>
    <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
        <i class="fa-solid fa-circle-check me-2"></i> ¡Venta eliminada del historial! Las unidades fueron deducidas automáticamente del acumulador del libro.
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

    <!-- Card 4: Facturación Total -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card">
            <div class="kpi-label">Facturación Estimada</div>
            <div class="kpi-value text-success">$<?php echo number_format($totalIngresos, 2); ?></div>
            <small class="text-secondary opacity-75 mt-1 d-block">Promedio: $<?php echo number_format($precioPromedio, 2); ?> / libro</small>
        </div>
    </div>
</div>

<!-- ========================================================================
     TABLAS DE INVENTARIO Y SUCURSALES (PARTE SUPERIOR CON SCROLL COMPACTO)
     ======================================================================== -->
<div class="row g-4 mb-4">
    <!-- Tabla 1: Inventario de Libros (col-lg-8 para visualización óptima) -->
    <div class="col-12 col-lg-8">
        <div class="surface-card h-100 d-flex flex-column">
            <div class="surface-header">
                <h2 class="surface-title">Libros en Inventario</h2>
                <div class="d-flex align-items-center gap-2">
                    <input type="text" class="table-search-input" placeholder="Buscar libro..." aria-label="Buscar libro en inventario" data-table-search="#tablaLibrosDashboard">
                    <a href="views/titulos/index.php" class="btn-secondary-action py-1 px-2 small">Ver catálogo</a>
                </div>
            </div>
            <!-- Contenedor con scroll interno que se activa cuando hay desborde hacia el footer -->
            <div class="table-responsive flex-grow-1" style="max-height: 480px; overflow-y: auto;">
                <table class="table table-minimal align-middle" id="tablaLibrosDashboard">
                    <thead class="sticky-top bg-white">
                        <tr>
                            <th>Título</th>
                            <th>Género</th>
                            <th>Editorial</th>
                            <th>Precio</th>
                            <th class="text-end">Historial / Editar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($libros)): ?>
                            <?php foreach ($libros as $l): ?>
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
                                            <!-- Ver historial de ventas del libro -->
                                            <a href="views/titulos/historial.php?id=<?php echo urlencode($l['id_titulo']); ?>" class="btn-icon-action" title="Ver historial de ventas de este libro">
                                                <i class="fa-solid fa-clock-rotate-left"></i>
                                            </a>
                                            <!-- Editar libro -->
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

    <!-- Tabla 2: Red de Sucursales (col-lg-4 para balance perfecto) -->
    <div class="col-12 col-lg-4">
        <div class="surface-card h-100 d-flex flex-column">
            <div class="surface-header">
                <h2 class="surface-title">Red de Sucursales</h2>
                <div class="d-flex align-items-center gap-2">
                    <input type="text" class="table-search-input" placeholder="Buscar tienda..." aria-label="Buscar sucursal por nombre o ciudad" data-table-search="#tablaTiendasDashboard">
                    <a href="views/tiendas/index.php" class="btn-secondary-action py-1 px-2 small">Ver todas</a>
                </div>
            </div>
            <!-- Contenedor con scroll interno que se activa cuando hay desborde hacia el footer -->
            <div class="table-responsive flex-grow-1" style="max-height: 480px; overflow-y: auto;">
                <table class="table table-minimal align-middle" id="tablaTiendasDashboard">
                    <thead class="sticky-top bg-white">
                        <tr>
                            <th>Sucursal</th>
                            <th>Ubicación</th>
                            <th class="text-end">Historial / Editar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($tiendas)): ?>
                            <?php foreach ($tiendas as $t): ?>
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
                                            <!-- Ver historial de ventas de la sucursal -->
                                            <a href="views/tiendas/historial.php?id=<?php echo urlencode($t['id_tienda']); ?>" class="btn-icon-action" title="Ver historial de ventas de esta tienda">
                                                <i class="fa-solid fa-clock-rotate-left"></i>
                                            </a>
                                            <!-- Editar sucursal -->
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

<!-- ========================================================================
     HISTORIAL DE VENTAS RECIENTES (PARTE INFERIOR CON SCROLL COMPACTO)
     ======================================================================== -->
<div class="surface-card mb-4">
    <div class="surface-header">
        <div>
            <h2 class="surface-title"><i class="fa-solid fa-clock-rotate-left me-2 text-primary"></i> Historial de Ventas Recientes</h2>
            <small class="text-muted">Registro en tiempo real de transacciones por sucursal y libro.</small>
        </div>
    </div>
    <!-- Contenedor con scroll interno para mostrar ~5 ventas y no alargar hacia abajo -->
    <div class="table-responsive" style="max-height: 330px; overflow-y: auto;">
        <table class="table table-minimal align-middle">
            <thead class="sticky-top bg-white">
                <tr>
                    <th>Fecha / Hora</th>
                    <th>N° Orden</th>
                    <th>Libro Vendido</th>
                    <th>Sucursal (Tienda)</th>
                    <th>Cantidad</th>
                    <th>Descuento</th>
                    <th>Total</th>
                    <th class="text-end" style="width: 80px;">Acción</th>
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
                            <td class="font-monospace small text-secondary">
                                <?php echo htmlspecialchars($vr['num_orden']); ?>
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
                            <td class="small text-muted">
                                <?php echo (int)$vr['descuento']; ?>%
                            </td>
                            <td class="fw-bold text-success">
                                $<?php echo number_format($vr['total'], 2); ?>
                            </td>
                            <td class="text-end">
                                <a href="views/ventas/eliminar.php?tienda=<?php echo urlencode($vr['id_tienda']); ?>&orden=<?php echo urlencode($vr['num_orden']); ?>&titulo=<?php echo urlencode($vr['id_titulo']); ?>&return=dashboard" 
                                   class="btn-icon-action danger" 
                                   title="Eliminar esta venta"
                                   onclick="return confirm('¿Está seguro de eliminar esta venta? Esta acción restará las unidades del acumulador del libro.');">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">No hay transacciones registradas aún.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
