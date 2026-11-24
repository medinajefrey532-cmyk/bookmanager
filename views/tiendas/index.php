<?php
/**
 * ============================================================================
 * VISTA: Red de Tiendas (views/tiendas/index.php)
 * ============================================================================
 * Esta página lista todas las sucursales de distribución de la librería.
 * Utiliza Programación Orientada a Objetos y sentencias preparadas de PDO.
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
    <div>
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
    <!-- Esta condición comprueba si se registró una tienda con éxito -->
    <?php if ($_GET['msg'] === 'creada'): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i> Tienda registrada exitosamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <!-- Esta condición comprueba si se actualizaron los datos con éxito -->
    <?php elseif ($_GET['msg'] === 'actualizada'): ?>
        <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i> Datos de la tienda actualizados.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <!-- Esta condición comprueba si se eliminó una tienda con éxito -->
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
        <!-- Esta línea muestra el conteo total de sucursales -->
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
                    <th style="width: 90px;">Código</th>
                    <th>Nombre de la Tienda</th>
                    <th>Dirección</th>
                    <th>Ciudad / Estado</th>
                    <th>C.P.</th>
                    <th class="text-end" style="width: 110px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <!-- Esta condición valida si hay tiendas para mostrar -->
                <?php if (!empty($tiendas)): ?>
                    <!-- Este ciclo recorre cada sucursal -->
                    <?php foreach ($tiendas as $t): ?>
                        <tr>
                            <td>
                                <!-- Esta línea muestra el código de la tienda en badge minimalista -->
                                <span class="pill-badge slate font-monospace"><?php echo htmlspecialchars($t['id_tienda']); ?></span>
                            </td>
                            <td class="fw-semibold text-dark">
                                <!-- Esta línea muestra el nombre de la tienda protegido contra inyección de código -->
                                <?php echo htmlspecialchars($t['nombre_tienda']); ?>
                            </td>
                            <td class="text-secondary small">
                                <!-- Esta línea muestra la dirección o un guión si está vacía -->
                                <?php echo htmlspecialchars($t['direccion'] ?: '—'); ?>
                            </td>
                            <td class="small">
                                <!-- Esta línea muestra la ciudad y estado de ubicación -->
                                <i class="fa-solid fa-location-dot text-muted me-1"></i>
                                <?php echo htmlspecialchars($t['ciudad']); ?>
                                <?php if (!empty($t['estado'])): ?>
                                    <span class="text-muted">(<?php echo htmlspecialchars($t['estado']); ?>)</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <!-- Esta línea muestra el código postal -->
                                <span class="text-muted small"><?php echo htmlspecialchars($t['codigo_postal'] ?: '—'); ?></span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <!-- Este botón abre el formulario de editar pasando el ID por la URL -->
                                    <a href="editar.php?id=<?php echo urlencode($t['id_tienda']); ?>" class="btn-icon-action" title="Editar">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <!-- Este botón abre la confirmación de eliminación pasando el ID por la URL -->
                                    <a href="eliminar.php?id=<?php echo urlencode($t['id_tienda']); ?>" class="btn-icon-action danger" title="Eliminar">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Este mensaje se muestra cuando no hay sucursales registradas -->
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

<!-- Esta línea incluye el pie de página y scripts de interacción -->
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
