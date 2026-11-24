<?php
/**
 * ============================================================================
 * VISTA: Catálogo de Títulos (views/titulos/index.php)
 * ============================================================================
 * Esta página muestra la lista completa de libros registrados en la base de datos.
 * Incluye sentencias PDO seguras, buscador en vivo, historial de ventas y acciones.
 */

// Esta línea incluye la configuración de conexión a la base de datos
require_once __DIR__ . '/../../config/database.php';

// Esta línea incluye la clase modelo Titulo
require_once __DIR__ . '/../../models/Titulo.php';

// Esta línea crea la instancia de conexión
$database = new Database();

// Esta línea obtiene la conexión activa a MySQL
$db = $database->getConnection();

// Esta línea crea el objeto del modelo Titulo con inyección de dependencia
$tituloModel = new Titulo($db);

// Esta línea ejecuta el método getAll() para traer todos los libros con sus editoriales
$titulos = $tituloModel->getAll();

// Estas variables definen el título de la pestaña, la sección activa del menú y la ruta base
$page_title = "Catálogo de Títulos - BookManager";
$active_page = "titulos";
$base_url = "../../";

// Esta línea carga el encabezado visual
require_once __DIR__ . '/../../includes/header.php';
?>

<!-- Encabezado de la sección -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-1">Inventario de Títulos</h1>
        <p class="text-secondary small mb-0">Catálogo de obras, precios, editoriales y control de ventas.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <!-- Botón para registrar venta directa -->
        <a href="../ventas/crear.php" class="btn-secondary-action">
            <i class="fa-solid fa-cart-shopping fa-xs"></i>
            <span>Registrar Venta</span>
        </a>
        <!-- Este botón lleva al formulario para registrar un nuevo libro -->
        <a href="crear.php" class="btn-primary-action">
            <i class="fa-solid fa-plus fa-xs"></i>
            <span>Registrar Libro</span>
        </a>
    </div>
</div>

<!-- ========================================================================
     ALERTAS DE CONFIRMACIÓN (Notificaciones de éxito o error)
     ======================================================================== -->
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

<!-- ========================================================================
     TABLA DE LIBROS RESPONSIVA
     ======================================================================== -->
<div class="surface-card">
    <div class="surface-header">
        <h2 class="surface-title"><?php echo count($titulos); ?> Obras Registradas</h2>
        <div class="d-flex align-items-center gap-2">
            <!-- Innovación: campo de búsqueda en vivo que filtra instantáneamente -->
            <input type="text" class="table-search-input" placeholder="Buscar por título o editorial..." data-table-search="#tablaCatalogoLibros">
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-minimal align-middle" id="tablaCatalogoLibros">
            <thead>
                <tr>
                    <th style="width: 60px;">Portada</th>
                    <th>Título de la Obra</th>
                    <th>Género</th>
                    <th>Editorial</th>
                    <th>Precio</th>
                    <th>Ventas Totales</th>
                    <th class="text-end" style="width: 170px;">Acciones</th>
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
                                <!-- Muestra las ventas totales con acceso rápido al historial -->
                                <a href="historial.php?id=<?php echo urlencode($libro['id_titulo']); ?>" class="text-decoration-none" title="Ver historial de ventas de este libro">
                                    <span class="pill-badge emerald fw-bold">
                                        <i class="fa-solid fa-chart-line me-1"></i><?php echo number_format((int)$libro['ventas_anuales']); ?> u.
                                    </span>
                                </a>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <!-- Botón para vender ejemplares de este libro -->
                                    <a href="../ventas/crear.php?libro=<?php echo urlencode($libro['id_titulo']); ?>" class="btn-icon-action text-success" title="Registrar venta de este libro">
                                        <i class="fa-solid fa-cart-plus"></i>
                                    </a>
                                    <!-- Botón para ver historial detallado de ventas del libro -->
                                    <a href="historial.php?id=<?php echo urlencode($libro['id_titulo']); ?>" class="btn-icon-action" title="Ver historial de transacciones">
                                        <i class="fa-solid fa-clock-rotate-left"></i>
                                    </a>
                                    <!-- Botón para editar el libro -->
                                    <a href="editar.php?id=<?php echo urlencode($libro['id_titulo']); ?>" class="btn-icon-action" title="Editar datos del libro">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <!-- Botón para eliminar el libro -->
                                    <a href="eliminar.php?id=<?php echo urlencode($libro['id_titulo']); ?>" class="btn-icon-action danger" title="Eliminar del catálogo">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <p class="mb-2">No hay libros registrados en el inventario.</p>
                            <a href="crear.php" class="btn-primary-action py-1 px-3 small">Registrar primer libro</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
