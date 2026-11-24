<?php
/**
 * ============================================================================
 * VISTA: Red de Tiendas (views/tiendas/index.php)
 * ============================================================================
 * Esta página lista todas las sucursales de distribución de la librería.
 * Utiliza Programación Orientada a Objetos, PDO, buscador e historial de ventas.
 */

// Esta línea incluye la clase de configuración de la base de datos
require_once __DIR__ . '/../../config/database.php';

// Esta línea incluye la clase modelo Tienda
require_once __DIR__ . '/../../models/Tienda.php';

// Esta línea crea la instancia de conexión
$database = new Database();

// Esta línea obtiene la conexión PDO activa
$db = $database->getConnection();

// Esta línea crea el objeto del modelo Tienda con la conexión inyectada
$tiendaModel = new Tienda($db);

// Esta línea ejecuta la consulta para traer todas las tiendas ordenadas
$tiendas = $tiendaModel->getAll();

// Estas variables definen el título de la pestaña, la sección activa del menú y la ruta base
$page_title = "Tiendas - BookManager";
$active_page = "tiendas";
$base_url = "../../";

// Esta línea carga el encabezado visual y menú lateral
require_once __DIR__ . '/../../includes/header.php';
?>

<!-- Encabezado de la sección -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-1">Red de Tiendas</h1>
        <p class="text-secondary small mb-0">Listado de sucursales y puntos de venta autorizados.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <!-- Botón para registrar venta directa -->
        <a href="../ventas/crear.php" class="btn-secondary-action">
            <i class="fa-solid fa-cart-shopping fa-xs"></i>
            <span>Registrar Venta</span>
        </a>
        <!-- Este botón lleva al formulario para registrar una nueva tienda -->
        <a href="crear.php" class="btn-primary-action">
            <i class="fa-solid fa-plus fa-xs"></i>
            <span>Registrar Tienda</span>
        </a>
    </div>
</div>

<!-- ========================================================================
     ALERTAS DE CONFIRMACIÓN (Notificaciones automáticas)
     ======================================================================== -->
<?php if (isset($_GET['msg'])): ?>
    <?php if ($_GET['msg'] === 'creada'): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i> Tienda registrada exitosamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($_GET['msg'] === 'actualizada'): ?>
        <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i> Datos de la tienda actualizados.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($_GET['msg'] === 'eliminada'): ?>
        <div class="alert alert-secondary alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="fa-solid fa-trash me-2"></i> Tienda eliminada del sistema.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
<?php endif; ?>

<!-- ========================================================================
     TABLA DE TIENDAS RESPONSIVA
     ======================================================================== -->
<div class="surface-card">
    <div class="surface-header">
        <h2 class="surface-title"><?php echo count($tiendas); ?> Sucursales Registradas</h2>
        <div class="d-flex align-items-center gap-2">
            <!-- Innovación: buscador en tiempo real para filtrar tiendas al instante -->
            <input type="text" class="table-search-input" placeholder="Buscar por nombre o ciudad..." data-table-search="#tablaSucursalesTiendas">
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-minimal align-middle" id="tablaSucursalesTiendas">
            <thead>
                <tr>
                    <th style="width: 80px;">Código</th>
                    <th>Nombre de la Tienda</th>
                    <th>Dirección</th>
                    <th>Ciudad / Estado</th>
                    <th>C.P.</th>
                    <th class="text-end" style="width: 170px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($tiendas)): ?>
                    <?php foreach ($tiendas as $t): ?>
                        <tr>
                            <td>
                                <span class="pill-badge slate font-monospace"><?php echo htmlspecialchars($t['id_tienda']); ?></span>
                            </td>
                            <td class="fw-semibold text-dark">
                                <?php echo htmlspecialchars($t['nombre_tienda']); ?>
                            </td>
                            <td class="text-secondary small">
                                <?php echo htmlspecialchars($t['direccion'] ?: '—'); ?>
                            </td>
                            <td class="small">
                                <i class="fa-solid fa-location-dot text-muted me-1"></i>
                                <?php echo htmlspecialchars($t['ciudad']); ?>
                                <?php if (!empty($t['estado'])): ?>
                                    <span class="text-muted">(<?php echo htmlspecialchars($t['estado']); ?>)</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="text-muted small"><?php echo htmlspecialchars($t['codigo_postal'] ?: '—'); ?></span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <!-- Botón para registrar una venta en esta tienda -->
                                    <a href="../ventas/crear.php?tienda=<?php echo urlencode($t['id_tienda']); ?>" class="btn-icon-action text-success" title="Registrar venta en esta sucursal">
                                        <i class="fa-solid fa-cart-plus"></i>
                                    </a>
                                    <!-- Botón para ver el historial de ventas de esta sucursal -->
                                    <a href="historial.php?id=<?php echo urlencode($t['id_tienda']); ?>" class="btn-icon-action" title="Ver historial de ventas de esta sucursal">
                                        <i class="fa-solid fa-clock-rotate-left"></i>
                                    </a>
                                    <!-- Botón para editar la tienda -->
                                    <a href="editar.php?id=<?php echo urlencode($t['id_tienda']); ?>" class="btn-icon-action" title="Editar datos">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <!-- Botón para eliminar la tienda -->
                                    <a href="eliminar.php?id=<?php echo urlencode($t['id_tienda']); ?>" class="btn-icon-action danger" title="Eliminar sucursal">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <p class="mb-2">No hay tiendas registradas aún.</p>
                            <a href="crear.php" class="btn-primary-action py-1 px-3 small">Crear primera tienda</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
