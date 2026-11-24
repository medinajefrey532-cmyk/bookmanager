<?php
/**
 * ============================================================================
 * VISTA: Catálogo de Títulos (views/titulos/index.php)
 * ============================================================================
 * Esta página muestra la lista completa de libros registrados en la base de datos.
 * Incluye sentencias PDO seguras, buscador en vivo y opciones de editar y eliminar.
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
    <div>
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
    <!-- Esta condición comprueba si se acaba de crear un libro -->
    <?php if ($_GET['msg'] === 'creado'): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i> Libro agregado exitosamente al catálogo.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <!-- Esta condición comprueba si se acaba de actualizar un libro -->
    <?php elseif ($_GET['msg'] === 'actualizado'): ?>
        <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i> Información del libro actualizada con éxito.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <!-- Esta condición comprueba si se acaba de eliminar un libro -->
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
        <!-- Esta línea muestra el número total de obras encontradas -->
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
                    <th style="width: 70px;">Portada</th>
                    <th>Título de la Obra</th>
                    <th>Género</th>
                    <th>Editorial</th>
                    <th>Precio</th>
                    <th>Ventas</th>
                    <th class="text-end" style="width: 110px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <!-- Esta condición valida si hay libros para mostrar -->
                <?php if (!empty($titulos)): ?>
                    <!-- Este ciclo recorre cada libro de la lista -->
                    <?php foreach ($titulos as $libro): ?>
                        <tr>
                            <td>
                                <!-- Portada simulada con las primeras dos letras -->
                                <div class="book-cover-badge">
                                    <?php echo htmlspecialchars(substr($libro['titulo'], 0, 2)); ?>
                                </div>
                            </td>
                            <td>
                                <!-- Esta línea imprime el título del libro -->
                                <div class="fw-semibold text-dark"><?php echo htmlspecialchars($libro['titulo']); ?></div>
                                <!-- Esta línea imprime el código ID del libro -->
                                <small class="text-muted font-monospace"><?php echo htmlspecialchars($libro['id_titulo']); ?></small>
                            </td>
                            <td>
                                <!-- Esta línea imprime el género con un badge estilizado -->
                                <span class="pill-badge slate"><?php echo htmlspecialchars($libro['tipo']); ?></span>
                            </td>
                            <td class="text-secondary small">
                                <!-- Esta línea imprime la editorial traída con el JOIN de SQL -->
                                <?php echo htmlspecialchars($libro['editorial']); ?>
                            </td>
                            <td class="fw-semibold text-dark">
                                <!-- Esta línea formatea el precio en formato monetario -->
                                $<?php echo number_format((float)$libro['precio'], 2); ?>
                            </td>
                            <td>
                                <!-- Esta línea muestra las ventas anuales acumuladas -->
                                <span class="text-muted small"><?php echo number_format((int)$libro['ventas_anuales']); ?> u.</span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <!-- Este botón abre el formulario de edición pasando el ID por la URL -->
                                    <a href="editar.php?id=<?php echo urlencode($libro['id_titulo']); ?>" class="btn-icon-action" title="Editar">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <!-- Este botón abre la confirmación de eliminación pasando el ID por la URL -->
                                    <a href="eliminar.php?id=<?php echo urlencode($libro['id_titulo']); ?>" class="btn-icon-action danger" title="Eliminar">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Este mensaje se muestra cuando no hay libros registrados -->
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

<!-- Esta línea incluye el pie de página y scripts de interacción -->
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
