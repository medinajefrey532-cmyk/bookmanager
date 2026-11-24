<?php
/**
 * Vista: Listado de Tiendas (CRUD - Leer)
 * Minimalist Edition
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$database = new Database();
$db = $database->getConnection();
$tiendaModel = new Tienda($db);

$tiendas = $tiendaModel->getAll();

$page_title = "Tiendas - BookManager";
$active_page = "tiendas";
$base_url = "../../";

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-1">Red de Tiendas</h1>
        <p class="text-secondary small mb-0">Listado de sucursales y puntos de venta autorizados.</p>
    </div>
    <div>
        <a href="crear.php" class="btn-primary-action">
            <i class="fa-solid fa-plus fa-xs"></i>
            <span>Registrar Tienda</span>
        </a>
    </div>
</div>

<!-- Alertas -->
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

<!-- Tabla de Tiendas -->
<div class="surface-card">
    <div class="surface-header">
        <h2 class="surface-title"><?php echo count($tiendas); ?> Sucursales Registradas</h2>
    </div>
    <div class="table-responsive">
        <table class="table table-minimal align-middle">
            <thead>
                <tr>
                    <th style="width: 100px;">Código</th>
                    <th>Nombre de la Tienda</th>
                    <th>Dirección</th>
                    <th>Ciudad / Estado</th>
                    <th>C.P.</th>
                    <th class="text-end" style="width: 120px;">Acciones</th>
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
                                    <a href="editar.php?id=<?php echo urlencode($t['id_tienda']); ?>" class="btn-icon-action" title="Editar">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <a href="eliminar.php?id=<?php echo urlencode($t['id_tienda']); ?>" class="btn-icon-action danger" title="Eliminar">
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
