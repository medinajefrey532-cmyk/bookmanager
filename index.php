<?php
/**
 * ============================================================================
 * DASHBOARD PRINCIPAL (index.php)
 * ============================================================================
 * Esta página centraliza las métricas clave de la librería, muestra los libros
 * en catálogo y las sucursales de distribución mediante POO y PDO.
 */

// Esta línea incluye la clase de conexión a la base de datos
require_once __DIR__ . '/config/database.php';

// Esta línea incluye el modelo de Tiendas
require_once __DIR__ . '/models/Tienda.php';

// Esta línea incluye el modelo de Títulos (Libros)
require_once __DIR__ . '/models/Titulo.php';

// Esta línea incluye el modelo de Publicadores (Editoriales)
require_once __DIR__ . '/models/Publicador.php';

// Esta línea crea una nueva instancia de la clase Database
$database = new Database();

// Esta línea obtiene la conexión activa PDO con MySQL
$db = $database->getConnection();

// Esta línea inicializa el modelo Tienda pasándole la conexión PDO por constructor
$tiendaModel = new Tienda($db);

// Esta línea inicializa el modelo Titulo pasándole la conexión PDO por constructor
$tituloModel = new Titulo($db);

// Esta línea inicializa el modelo Publicador pasándole la conexión PDO por constructor
$pubModel = new Publicador($db);

// ============================================================================
// OBTENCIÓN DE MÉTRICAS (¿De dónde salen estos números?)
// ============================================================================

// Esta línea consulta el conteo total de tiendas registradas (SELECT COUNT(*) FROM tiendas)
$totalTiendas = $tiendaModel->count();

// Esta línea consulta el conteo total de libros en catálogo (SELECT COUNT(*) FROM titulos)
$totalTitulos = $tituloModel->count();

// Esta línea consulta la cantidad de editoriales registradas (SELECT COUNT(*) FROM publicadores)
$totalEditoriales = $pubModel->count();

// Esta línea calcula las ventas anuales acumuladas (SELECT SUM(ventas_anuales) FROM titulos)
// ¿De dónde sale? De sumar todas las copias vendidas registradas en cada libro del inventario
$totalVentas = $tituloModel->totalVentas();

// Esta línea calcula el dinero total bruto generado multiplicando (precio * ventas_anuales)
$totalIngresos = $tituloModel->totalIngresos();

// Esta línea calcula el precio promedio por ejemplar (SELECT AVG(precio) FROM titulos)
$precioPromedio = $tituloModel->avgPrecio();

// Esta línea obtiene la lista de libros ordenada para la tabla del dashboard
$libros = $tituloModel->getAll();

// Esta línea obtiene la lista de sucursales para la tabla del dashboard
$tiendas = $tiendaModel->getAll();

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
        <!-- Esta línea muestra el título principal -->
        <h1 class="h4 fw-bold mb-1">Panel de Control</h1>
        <!-- Esta línea muestra la descripción del dashboard -->
        <p class="text-secondary small mb-0">Métricas en tiempo real del inventario, ventas y sucursales.</p>
    </div>
</div>

<!-- ========================================================================
     TARJETAS DE MÉTRICAS (KPIs)
     Totalmente responsivas: 1 columna en móviles, 2 en tablets, 4 en PCs
     ======================================================================== -->
<div class="row g-3 mb-4">
    <!-- Card 1: Cantidad de Libros -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card">
            <div class="kpi-label">Catálogo de Libros</div>
            <!-- Esta línea imprime el total de libros -->
            <div class="kpi-value"><?php echo $totalTitulos; ?></div>
            <small class="text-secondary opacity-75 mt-1 d-block"><?php echo $totalEditoriales; ?> editoriales asociadas</small>
        </div>
    </div>

    <!-- Card 2: Tiendas Activas -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card">
            <div class="kpi-label">Tiendas Activas</div>
            <!-- Esta línea imprime el total de tiendas -->
            <div class="kpi-value"><?php echo $totalTiendas; ?></div>
            <small class="text-secondary opacity-75 mt-1 d-block">Puntos de distribución</small>
        </div>
    </div>

    <!-- Card 3: Unidades Vendidas -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card">
            <div class="kpi-label">Copias Vendidas</div>
            <!-- Esta línea imprime la suma total de unidades vendidas -->
            <div class="kpi-value"><?php echo number_format($totalVentas); ?></div>
            <small class="text-secondary opacity-75 mt-1 d-block">Unidades en el año</small>
        </div>
    </div>

    <!-- Card 4: Facturación Total (Innovación) -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card">
            <div class="kpi-label">Facturación Estimada</div>
            <!-- Esta línea imprime el dinero total generado sumando (precio * ventas) -->
            <div class="kpi-value text-success">$<?php echo number_format($totalIngresos, 2); ?></div>
            <small class="text-secondary opacity-75 mt-1 d-block">Promedio: $<?php echo number_format($precioPromedio, 2); ?> / libro</small>
        </div>
    </div>
</div>

<!-- ========================================================================
     TABLAS DE DATOS
     ======================================================================== -->
<div class="row g-4">
    <!-- Tabla 1: Inventario de Libros -->
    <div class="col-12 col-lg-7">
        <div class="surface-card">
            <div class="surface-header">
                <h2 class="surface-title">Libros en Inventario</h2>
                <div class="d-flex align-items-center gap-2">
                    <!-- Innovación: campo de búsqueda en vivo que filtra la tabla al escribir -->
                    <input type="text" class="table-search-input" placeholder="Buscar libro o autor..." data-table-search="#tablaLibrosDashboard">
                    <a href="views/titulos/index.php" class="btn-secondary-action py-1 px-2 small">Ver catálogo</a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-minimal align-middle" id="tablaLibrosDashboard">
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Género</th>
                            <th>Editorial</th>
                            <th>Precio</th>
                            <th class="text-end">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Esta condición verifica si existen libros en la base de datos -->
                        <?php if (!empty($libros)): ?>
                            <!-- Este ciclo recorre los primeros 6 libros para listarlos -->
                            <?php foreach (array_slice($libros, 0, 6) as $l): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <!-- Esta caja simula una portada minimalista con las dos primeras letras -->
                                            <div class="book-cover-badge">
                                                <?php echo htmlspecialchars(substr($l['titulo'], 0, 2)); ?>
                                            </div>
                                            <div>
                                                <!-- Esta línea imprime el título del libro protegido contra ataques XSS -->
                                                <div class="fw-semibold text-dark"><?php echo htmlspecialchars($l['titulo']); ?></div>
                                                <small class="text-muted font-monospace"><?php echo htmlspecialchars($l['id_titulo']); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <!-- Esta línea muestra el género -->
                                        <span class="pill-badge slate"><?php echo htmlspecialchars($l['tipo']); ?></span>
                                    </td>
                                    <td class="text-secondary small">
                                        <!-- Esta línea muestra la editorial traída mediante el JOIN -->
                                        <?php echo htmlspecialchars($l['editorial']); ?>
                                    </td>
                                    <td class="fw-semibold text-dark">
                                        <!-- Esta línea formatea el precio en moneda con dos decimales -->
                                        $<?php echo number_format((float)$l['precio'], 2); ?>
                                    </td>
                                    <td class="text-end">
                                        <!-- Este botón permite ir a editar el libro -->
                                        <a href="views/titulos/editar.php?id=<?php echo urlencode($l['id_titulo']); ?>" class="btn-icon-action" title="Editar">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <!-- Este mensaje se muestra si la tabla está vacía -->
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">No hay libros registrados en este momento.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tabla 2: Red de Sucursales -->
    <div class="col-12 col-lg-5">
        <div class="surface-card">
            <div class="surface-header">
                <h2 class="surface-title">Red de Sucursales</h2>
                <div class="d-flex align-items-center gap-2">
                    <!-- Innovación: buscador en vivo para sucursales -->
                    <input type="text" class="table-search-input" placeholder="Buscar tienda..." data-table-search="#tablaTiendasDashboard">
                    <a href="views/tiendas/index.php" class="btn-secondary-action py-1 px-2 small">Ver todas</a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-minimal align-middle" id="tablaTiendasDashboard">
                    <thead>
                        <tr>
                            <th>Sucursal</th>
                            <th>Ubicación</th>
                            <th class="text-end">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Esta condición verifica si hay tiendas registradas -->
                        <?php if (!empty($tiendas)): ?>
                            <!-- Este ciclo recorre las sucursales -->
                            <?php foreach (array_slice($tiendas, 0, 6) as $t): ?>
                                <tr>
                                    <td>
                                        <!-- Esta línea imprime el nombre de la tienda -->
                                        <div class="fw-semibold text-dark"><?php echo htmlspecialchars($t['nombre_tienda']); ?></div>
                                        <small class="text-muted font-monospace"><?php echo htmlspecialchars($t['id_tienda']); ?></small>
                                    </td>
                                    <td class="text-secondary small">
                                        <!-- Esta línea imprime la ciudad y estado -->
                                        <i class="fa-solid fa-location-dot me-1 text-muted"></i>
                                        <?php echo htmlspecialchars($t['ciudad']); ?>
                                    </td>
                                    <td class="text-end">
                                        <!-- Este botón permite ir a editar la tienda -->
                                        <a href="views/tiendas/editar.php?id=<?php echo urlencode($t['id_tienda']); ?>" class="btn-icon-action" title="Editar">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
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

<!-- Esta línea incluye el cierre HTML y los scripts JavaScript -->
<?php require_once __DIR__ . '/includes/footer.php'; ?>
