<?php
/**
 * Vista: Catálogo de Títulos (CRUD - Leer)
 * Minimalist Edition
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$database = new Database();
$db = $database->getConnection();
$tituloModel = new Titulo($db);

$titulos = $tituloModel->getAll();

$page_title = "Títulos - BookManager";
$active_page = "titulos";
$base_url = "../../";

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-1">Inventario de Títulos</h1>
        <p class="text-secondary small mb-0">Catálogo de obras, precios, editoriales y control de ventas.</p>
    </div>
    <div>
        <a href="crear.php" class="btn-primary-action">
            <i class="fa-solid fa-plus fa-xs"></i>
            <span>Registrar Libro</span>
        </a>
    </div>
</div>

<!-- Alertas -->
<?php if (isset($_GET['msg'])): ?>
    <?php if ($_GET['msg'] === 'creado'): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i> Libro agregado exitosamente al catálogo.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($_GET['msg'] === 'actualizado'): ?>
        <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i> Información del libro actualizada con éxito.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($_GET['msg'] === 'eliminado'): ?>
        <div class="alert alert-secondary alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="fa-solid fa-trash me-2"></i> El libro ha sido eliminado del catálogo.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
<?php endif; ?>

<!-- Tabla de Libros -->
<div class="surface-card">
    <div class="surface-header">
        <h2 class="surface-title"><?php echo count($titulos); ?> Obras Registradas</h2>
    </div>
    <div class="table-responsive">
        <table class="table table-minimal align-middle">
            <thead>
                <tr>
                    <th style="width: 80px;">Portada</th>
                    <th>Título de la Obra</th>
                    <th>Género</th>
                    <th>Editorial</th>
                    <th>Precio</th>
                    <th>Ventas</th>
                    <th class="text-end" style="width: 120px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($titulos)): ?>
                    <?php foreach ($titulos as $libro): ?>
                        <tr>
                            <td>
                                <div class="book-cover-badge">
                                    <?php echo htmlspecialchars(substr($libro['titulo'], 0, 2)); ?>
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark"><?php echo htmlspecialchars($libro['titulo']); ?></div>
                                <small class="text-muted font-monospace"><?php echo htmlspecialchars($libro['id_titulo']); ?></small>
                            </td>
                            <td>
                                <span class="pill-badge slate"><?php echo htmlspecialchars($libro['tipo']); ?></span>
                            </td>
                            <td class="text-secondary small">
                                <?php echo htmlspecialchars($libro['editorial']); ?>
                            </td>
                            <td class="fw-semibold text-dark">
                                $<?php echo number_format((float)$libro['precio'], 2); ?>
                            </td>
                            <td>
                                <span class="text-muted small"><?php echo number_format((int)$libro['ventas_anuales']); ?> u.</span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="editar.php?id=<?php echo urlencode($libro['id_titulo']); ?>" class="btn-icon-action" title="Editar">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <a href="eliminar.php?id=<?php echo urlencode($libro['id_titulo']); ?>" class="btn-icon-action danger" title="Eliminar">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <p class="mb-2">No hay libros en el catálogo.</p>
                            <a href="crear.php" class="btn-primary-action py-1 px-3 small">Registrar primer libro</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
