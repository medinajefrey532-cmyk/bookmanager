<?php
/**
 * ============================================================================
 * VISTA: Historial de Ventas por Tienda (views/tiendas/historial.php)
 * ============================================================================
 * Muestra el registro detallado de todas las ventas realizadas por una sucursal:
 * qué libros vendió, las cantidades, las fechas y el dinero recaudado.
 */

// Esta línea incluye la configuración de la base de datos
require_once __DIR__ . '/../../config/database.php';

// Estas líneas incluyen los modelos
require_once __DIR__ . '/../../models/Tienda.php';
require_once __DIR__ . '/../../models/Venta.php';

// Esta línea crea la conexión PDO
$database = new Database();
$db = $database->getConnection();

// Estas líneas instancian los modelos
$tiendaModel = new Tienda($db);
$ventaModel = new Venta($db);

// Esta línea obtiene el código de la tienda desde la URL
$id = trim($_GET['id'] ?? '');

// Si no hay ID, regresa al listado
if (empty($id)) {
    header("Location: index.php");
    exit;
}

// Esta línea busca los datos de la tienda
$tienda = $tiendaModel->getById($id);

// Si la tienda no existe, regresa al listado
if (!$tienda) {
    header("Location: index.php");
    exit;
}

// Esta línea consulta el historial de transacciones de esta sucursal
$historial = $ventaModel->getHistorialByTienda($id);

// Estas líneas calculan totales de la sucursal
$totalCopias = 0;
$totalRecaudado = 0.0;
foreach ($historial as $h) {
    $totalCopias += (int)$h['cantidad'];
    $totalRecaudado += (float)$h['total'];
}

// Variables de encabezado
$page_title = "Historial: " . $tienda['nombre_tienda'] . " - BookManager";
$active_page = "tiendas";
$base_url = "../../";

require_once __DIR__ . '/../../includes/header.php';
?>

<!-- Encabezado de la página de historial -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <span class="pill-badge slate font-monospace"><?php echo htmlspecialchars($tienda['id_tienda']); ?></span>
            <h1 class="h4 fw-bold mb-0"><?php echo htmlspecialchars($tienda['nombre_tienda']); ?></h1>
        </div>
        <p class="text-secondary small mb-0">
            <i class="fa-solid fa-location-dot me-1 text-muted"></i>
            <?php echo htmlspecialchars($tienda['ciudad'] . ($tienda['estado'] ? ', ' . $tienda['estado'] : '')); ?>
            &bull; <?php echo htmlspecialchars($tienda['direcc_tienda'] ?: 'Sin dirección registrada'); ?>
        </p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="index.php" class="btn-secondary-action">
            <i class="fa-solid fa-arrow-left fa-xs"></i>
            <span>Volver a Tiendas</span>
        </a>
    </div>
</div>

<!-- Resumen de Ventas de la Sucursal -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-4">
        <div class="kpi-card">
            <div class="kpi-label">Transacciones</div>
            <div class="kpi-value"><?php echo count($historial); ?></div>
            <small class="text-muted">Ventas registradas</small>
        </div>
    </div>
    <div class="col-12 col-sm-4">
        <div class="kpi-card">
            <div class="kpi-label">Copias Distribuidas</div>
            <div class="kpi-value text-primary"><?php echo number_format($totalCopias); ?></div>
            <small class="text-muted">Ejemplares vendidos</small>
        </div>
    </div>
    <div class="col-12 col-sm-4">
        <div class="kpi-card">
            <div class="kpi-label">Recaudación Total</div>
            <div class="kpi-value text-success">$<?php echo number_format($totalRecaudado, 2); ?></div>
            <small class="text-muted">Dinero generado en esta sucursal</small>
        </div>
    </div>
</div>

<!-- Alerta de éxito al eliminar una venta -->
<?php if (isset($_GET['msg']) && $_GET['msg'] === 'venta_eliminada'): ?>
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
        <i class="fa-solid fa-circle-check me-2"></i> Venta eliminada con éxito del historial de esta sucursal.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Tabla del Historial de Ventas -->
<div class="surface-card">
    <div class="surface-header">
        <h2 class="surface-title">Historial de Ventas de la Sucursal (<?php echo count($historial); ?> operaciones)</h2>
    </div>
    <div class="table-responsive">
        <table class="table table-minimal align-middle">
            <thead>
                <tr>
                    <th>Fecha / Hora</th>
                    <th>N° Orden</th>
                    <th>Libro Vendido</th>
                    <th>Género</th>
                    <th>Cantidad</th>
                    <th>Descuento</th>
                    <th>Total</th>
                    <th class="text-end">Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($historial)): ?>
                    <?php foreach ($historial as $v): ?>
                        <tr>
                            <td class="text-muted small">
                                <i class="fa-regular fa-clock me-1"></i>
                                <?php echo date('d/m/Y H:i', strtotime($v['fecha_venta'])); ?>
                            </td>
                            <td class="font-monospace small text-secondary">
                                <?php echo htmlspecialchars($v['num_orden']); ?>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark"><?php echo htmlspecialchars($v['titulo']); ?></div>
                            </td>
                            <td>
                                <span class="pill-badge slate"><?php echo htmlspecialchars($v['tipo']); ?></span>
                            </td>
                            <td>
                                <span class="pill-badge emerald fw-bold">+<?php echo number_format($v['cantidad']); ?> u.</span>
                            </td>
                            <td class="small text-muted"><?php echo (int)$v['descuento']; ?>%</td>
                            <td class="fw-bold text-success">$<?php echo number_format($v['total'], 2); ?></td>
                            <td class="text-end">
                                <a href="../ventas/eliminar.php?tienda=<?php echo urlencode($v['id_tienda']); ?>&orden=<?php echo urlencode($v['num_orden']); ?>&titulo=<?php echo urlencode($v['id_titulo']); ?>&return=tienda&ref=<?php echo urlencode($tienda['id_tienda']); ?>" 
                                   class="btn-icon-action danger" 
                                   onclick="return confirm('¿Seguro que deseas eliminar esta venta?');" 
                                   title="Eliminar esta venta">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <p class="mb-0">Esta sucursal aún no tiene ventas registradas en el historial.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
