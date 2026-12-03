<?php
/**
 * ============================================================================
 * VISTA: Directorio de Autores (views/autores/index.php)
 * ============================================================================
 * Muestra los autores registrados en la tabla 'autores' junto con sus
 * biografías y la cantidad de libros vinculados en 'titulo_autor'.
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Autor.php';

$database = new Database();
$db = $database->getConnection();
$autorModel = new Autor($db);
$autores = $autorModel->getAll();

$page_title = "Autores - BookManager";
$active_page = "autores";
$base_url = "../../";

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-1">Directorio de Autores</h1>
        <p class="text-secondary small mb-0">Listado oficial de escritores, ubicación, contacto y obras asociadas.</p>
    </div>
</div>

<div class="surface-card">
    <div class="surface-header">
        <h2 class="surface-title"><?php echo count($autores); ?> Autores Registrados</h2>
        <div class="d-flex align-items-center gap-2">
            <input type="text" class="table-search-input" placeholder="Buscar por nombre o ciudad..." aria-label="Buscar autores por nombre o ciudad" data-table-search="#tablaAutores">
        </div>
    </div>
    <div class="table-responsive" style="max-height: calc(100vh - 280px); min-height: 240px; overflow-y: auto;">
        <table class="table table-minimal align-middle" id="tablaAutores">
            <thead class="sticky-top bg-white">
                <tr>
                    <th>ID Autor</th>
                    <th>Nombre Completo</th>
                    <th>Teléfono</th>
                    <th>Ciudad / Estado</th>
                    <th>Obras</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($autores)): ?>
                    <?php foreach ($autores as $a): ?>
                        <tr>
                            <td>
                                <span class="pill-badge slate font-monospace"><?php echo htmlspecialchars($a['id_autor']); ?></span>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">
                                    <?php echo htmlspecialchars(trim($a['nombre']) . ' ' . trim($a['apellido'])); ?>
                                </div>
                                <?php if (!empty($a['biografia'])): ?>
                                    <small class="text-muted d-block text-truncate" style="max-width: 360px;" title="<?php echo htmlspecialchars($a['biografia']); ?>">
                                        <?php echo htmlspecialchars($a['biografia']); ?>
                                    </small>
                                <?php endif; ?>
                            </td>
                            <td class="text-secondary small font-monospace">
                                <?php echo htmlspecialchars($a['telefono']); ?>
                            </td>
                            <td class="small">
                                <i class="fa-solid fa-location-dot text-muted me-1"></i>
                                <?php echo htmlspecialchars(trim($a['ciudad']) . ', ' . trim($a['estado']) . ' (' . trim($a['pais']) . ')'); ?>
                            </td>
                            <td>
                                <span class="pill-badge emerald fw-bold"><?php echo (int)$a['total_libros']; ?> libro(s)</span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">No hay autores registrados.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
