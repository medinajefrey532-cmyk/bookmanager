<?php
/**
 * ============================================================================
 * VISTA: Historial de Ventas por Libro (views/titulos/historial.php)
 * ============================================================================
 * Muestra el registro detallado de cada venta realizada de un libro en específico:
 * qué tienda lo vendió, cuántas copias, la fecha y el total recaudado.
 */

// Esta línea incluye la configuración de la base de datos
require_once __DIR__ . '/../../config/database.php';

// Estas líneas incluyen los modelos
require_once __DIR__ . '/../../models/Titulo.php';
require_once __DIR__ . '/../../models/Venta.php';

// Esta línea crea la conexión PDO
$database = new Database();
$db = $database->getConnection();

// Estas líneas instancian los modelos
$tituloModel = new Titulo($db);
$ventaModel = new Venta($db);

// Esta línea obtiene el código del libro desde la URL
$id = trim($_GET['id'] ?? '');

// Si no hay ID, regresa al catálogo
if (empty($id)) {
    header("Location: index.php");
    exit;
}

// Esta línea busca los datos del libro
$libro = $tituloModel->getById($id);

// Si el libro no existe, regresa al catálogo
if (!$libro) {
    header("Location: index.php");
    exit;
}

// Esta línea consulta el historial de transacciones de este libro
$historial = $ventaModel->getHistorialByTitulo($id);
$autores = $tituloModel->getAutoresByTitulo($id);

// Estas líneas calculan los totales matemáticamente exactos a partir de las transacciones del historial
$totalCopiasLibro = 0;
$totalRecaudadoLibro = 0.0;
foreach ($historial as $h) {
    $totalCopiasLibro += (int)$h['cantidad'];
    $totalRecaudadoLibro += (float)$h['total'];
}

// Variables de encabezado
$page_title = "Historial: " . $libro['titulo'] . " - BookManager";
$active_page = "titulos";
$base_url = "../../";

require_once __DIR__ . '/../../includes/header.php';
?>

<!-- Encabezado de la página de historial -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <span class="pill-badge slate font-monospace"><?php echo htmlspecialchars($libro['id_titulo']); ?></span>
            <h1 class="h4 fw-bold mb-0"><?php echo htmlspecialchars($libro['titulo']); ?></h1>
        </div>
        <p class="text-secondary small mb-0">
            Historial completo de ventas y distribución por sucursal.
            <?php if (!empty($autores)): ?>
                &bull; <strong>Autor(es):</strong>
                <?php
                $nombresAutores = array_map(fn($a) => trim($a['nombre']) . ' ' . trim($a['apellido']), $autores);
                echo htmlspecialchars(implode(', ', $nombresAutores));
                ?>
            <?php endif; ?>
        </p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="index.php" class="btn-secondary-action">
            <i class="fa-solid fa-arrow-left fa-xs"></i>
            <span>Volver al Catálogo</span>
        </a>
    </div>
</div>

<!-- Resumen del Libro en Tarjetas (Totales 100% acordes con las transacciones de abajo) -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="kpi-card">
            <div class="kpi-label">Precio Actual</div>
            <div class="kpi-value">$<?php echo number_format($libro['precio'], 2); ?></div>
            <small class="text-muted"><?php echo htmlspecialchars($libro['tipo']); ?></small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="kpi-card">
            <div class="kpi-label">Copias Vendidas</div>
            <div class="kpi-value text-primary"><?php echo number_format($totalCopiasLibro); ?></div>
            <small class="text-muted">Total según transacciones</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="kpi-card">
            <div class="kpi-label">Ingresos Totales</div>
            <div class="kpi-value text-success">$<?php echo number_format($totalRecaudadoLibro, 2); ?></div>
            <small class="text-muted">Recaudación real acumulada</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="kpi-card">
            <div class="kpi-label">Editorial</div>
            <div class="fw-bold mt-2 text-dark text-truncate"><?php echo htmlspecialchars($libro['editorial']); ?></div>
            <small class="text-muted">Publicador oficial</small>
        </div>
    </div>
</div>

<!-- Alerta de éxito al eliminar una venta -->
<?php if (isset($_GET['msg']) && $_GET['msg'] === 'venta_eliminada'): ?>
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
        <i class="fa-solid fa-circle-check me-2"></i> Venta eliminada con éxito. Se restó automáticamente del total de copias vendidas.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Tabla del Historial de Ventas -->
<div class="surface-card">
    <div class="surface-header">
        <h2 class="surface-title">Transacciones Registradas (<?php echo count($historial); ?> ventas en historial)</h2>
    </div>
    <div class="table-responsive">
        <table class="table table-minimal align-middle">
            <thead>
                <tr>
                    <th>Fecha / Hora</th>
                    <th>N° Orden</th>
                    <th>Sucursal (Tienda)</th>
                    <th>Cantidad</th>
                    <th>Descuento</th>
                    <th>Total Recaudado</th>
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
                                <div class="fw-semibold text-dark"><?php echo htmlspecialchars($v['nombre_tienda']); ?></div>
                                <small class="text-muted"><?php echo htmlspecialchars($v['ciudad']); ?></small>
                            </td>
                            <td>
                                <span class="pill-badge slate fw-bold">+<?php echo number_format($v['cantidad']); ?> unidades</span>
                            </td>
                            <td class="small text-muted"><?php echo (int)$v['descuento']; ?>%</td>
                            <td class="fw-bold text-success">$<?php echo number_format($v['total'], 2); ?></td>
                            <td class="text-end">
                                <a href="../ventas/eliminar.php?tienda=<?php echo urlencode($v['id_tienda']); ?>&orden=<?php echo urlencode($v['num_orden']); ?>&titulo=<?php echo urlencode($v['id_titulo']); ?>&return=libro&ref=<?php echo urlencode($libro['id_titulo']); ?>" 
                                   class="btn-icon-action danger" 
                                   onclick="return confirm('¿Seguro que deseas eliminar esta venta de <?php echo $v['cantidad']; ?> ejemplares?');" 
                                   title="Eliminar esta venta">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <p class="mb-0">Aún no hay transacciones individuales registradas para este libro.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
