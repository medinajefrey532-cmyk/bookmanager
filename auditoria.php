<?php
/**
 * ============================================================================
 * MÓDULO DE AUDITORÍA AUTOMATIZADA DEL SISTEMA (auditoria.php)
 * ============================================================================
 * Ejecuta pruebas exhaustivas en tiempo real sobre la base de datos,
 * los modelos POO, los CRUDs y el sistema de historial de ventas.
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';
require_once __DIR__ . '/models/Publicador.php';
require_once __DIR__ . '/models/Venta.php';

$page_title = "Auditoría del Sistema - BookManager";
$active_page = "auditoria";
$base_url = "./";

require_once __DIR__ . '/includes/header.php';

$pruebas = [];
$totalPruebas = 0;
$pruebasPasadas = 0;

function registrarPrueba(&$pruebas, &$totalPruebas, &$pruebasPasadas, $nombre, $exito, $detalle) {
    $totalPruebas++;
    if ($exito) $pruebasPasadas++;
    $pruebas[] = [
        'nombre'  => $nombre,
        'exito'   => $exito,
        'detalle' => $detalle
    ];
}

// ============================================================================
// 1. Prueba de Conexión PDO
// ============================================================================
$database = new Database();
$db = $database->getConnection();
$database->ensureAllTablesAndHistory();

registrarPrueba(
    $pruebas, $totalPruebas, $pruebasPasadas,
    "Conexión a MySQL Remoto (PDO)",
    ($db !== null),
    $db ? "Conexión activa con el servidor sql112.infinityfree.com" : "Fallo de conexión"
);

// ============================================================================
// 2. Verificación de Tablas del Sistema
// ============================================================================
$tablasRequeridas = ['publicadores', 'tiendas', 'titulos', 'ventas'];
$tablasFaltantes = [];
foreach ($tablasRequeridas as $tbl) {
    try {
        $db->query("SELECT 1 FROM `{$tbl}` LIMIT 1");
    } catch (Exception $e) {
        $tablasFaltantes[] = $tbl;
    }
}

registrarPrueba(
    $pruebas, $totalPruebas, $pruebasPasadas,
    "Integridad de Tablas (4 tablas requeridas)",
    empty($tablasFaltantes),
    empty($tablasFaltantes) ? "Las 4 tablas existen: publicadores, tiendas, titulos, ventas" : "Faltan: " . implode(', ', $tablasFaltantes)
);

// ============================================================================
// 3. Verificación de Editoriales (Publicadores)
// ============================================================================
$pubModel = new Publicador($db);
$pubs = $pubModel->getAll();
registrarPrueba(
    $pruebas, $totalPruebas, $pruebasPasadas,
    "Catálogo de Editoriales (Publicadores)",
    count($pubs) > 0,
    count($pubs) . " editoriales disponibles para el <select> dinámico"
);

// ============================================================================
// 4. Verificación de Tiendas
// ============================================================================
$tiendaModel = new Tienda($db);
$tiendas = $tiendaModel->getAll();
registrarPrueba(
    $pruebas, $totalPruebas, $pruebasPasadas,
    "Red de Tiendas (Sucursales)",
    count($tiendas) > 0,
    count($tiendas) . " tiendas activas en la base de datos"
);

// ============================================================================
// 5. Verificación de Libros (Títulos)
// ============================================================================
$tituloModel = new Titulo($db);
$titulos = $tituloModel->getAll();
registrarPrueba(
    $pruebas, $totalPruebas, $pruebasPasadas,
    "Catálogo de Libros (Títulos)",
    count($titulos) > 0,
    count($titulos) . " libros registrados con precio, ventas y editorial"
);

// ============================================================================
// 6. Verificación de Entrelazado: Historial por CADA Libro
// ============================================================================
$ventaModel = new Venta($db);
$librosSinHistorial = 0;
foreach ($titulos as $l) {
    $hist = $ventaModel->getHistorialByTitulo($l['id_titulo']);
    if (empty($hist)) $librosSinHistorial++;
}
registrarPrueba(
    $pruebas, $totalPruebas, $pruebasPasadas,
    "Entrelazado de Historial por Libro",
    ($librosSinHistorial === 0),
    ($librosSinHistorial === 0) 
        ? "Todos los libros (" . count($titulos) . ") tienen transacciones en su historial" 
        : "Hay {$librosSinHistorial} libros sin historial registrado"
);

// ============================================================================
// 7. Verificación de Entrelazado: Historial por CADA Tienda
// ============================================================================
$tiendasSinHistorial = 0;
foreach ($tiendas as $t) {
    $hist = $ventaModel->getHistorialByTienda($t['id_tienda']);
    if (empty($hist)) $tiendasSinHistorial++;
}
registrarPrueba(
    $pruebas, $totalPruebas, $pruebasPasadas,
    "Entrelazado de Historial por Tienda",
    ($tiendasSinHistorial === 0),
    ($tiendasSinHistorial === 0) 
        ? "Todas las tiendas (" . count($tiendas) . ") tienen transacciones en su historial" 
        : "Hay {$tiendasSinHistorial} tiendas sin historial registrado"
);

// ============================================================================
// 8. Prueba Funcional CRUD Tiendas: Crear, Leer, Actualizar, Borrar
// ============================================================================
$testIdTienda = "TEST_" . substr(uniqid(), 0, 5);
$creoTienda = $tiendaModel->create([
    'id_tienda'     => $testIdTienda,
    'nombre_tienda' => 'Tienda Temporal de Auditoría',
    'ciudad'        => 'Santo Domingo',
    'direccion'     => 'Calle Test 123',
    'estado'        => 'Distrito Nacional',
    'codigo_postal' => '10101'
]);

$leyoTienda = $tiendaModel->getById($testIdTienda);
$actualizoTienda = $tiendaModel->update($testIdTienda, [
    'nombre_tienda' => 'Tienda Modificada en Auditoría',
    'ciudad'        => 'Santiago',
    'direccion'     => 'Calle Test 123',
    'estado'        => 'Santiago',
    'codigo_postal' => '51000'
]);
$eliminoTienda = $tiendaModel->delete($testIdTienda);

$crudTiendaExito = ($creoTienda && $leyoTienda && $actualizoTienda && $eliminoTienda);
registrarPrueba(
    $pruebas, $totalPruebas, $pruebasPasadas,
    "Prueba Funcional CRUD Tiendas (C-R-U-D completo)",
    $crudTiendaExito,
    $crudTiendaExito ? "Creación, lectura, actualización y eliminación de tienda ejecutadas al 100%" : "Fallo en operación de Tienda"
);

// ============================================================================
// 9. Prueba Funcional CRUD Títulos: Crear, Leer, Actualizar, Borrar
// ============================================================================
$testIdTitulo = "TEST_" . substr(uniqid(), 0, 5);
$creoTitulo = $tituloModel->create([
    'id_titulo'      => $testIdTitulo,
    'titulo'         => 'Libro de Auditoría Temporal',
    'tipo'           => 'Tecnología',
    'id_pub'         => $pubs[0]['id_pub'] ?? 'PUB01',
    'precio'         => 99.99,
    'avance'         => 0.00,
    'regalias'       => 10,
    'ventas_anuales' => 5,
    'fecha_pub'      => date('Y-m-d'),
    'notas'          => 'Prueba automatizada'
]);

$leyoTitulo = $tituloModel->getById($testIdTitulo);
$actualizoTitulo = $tituloModel->update($testIdTitulo, [
    'titulo'         => 'Libro Modificado en Auditoría',
    'tipo'           => 'Tecnología',
    'id_pub'         => $pubs[0]['id_pub'] ?? 'PUB01',
    'precio'         => 149.99,
    'avance'         => 0.00,
    'regalias'       => 10,
    'ventas_anuales' => 5,
    'fecha_pub'      => date('Y-m-d'),
    'notas'          => 'Prueba modificada'
]);
$eliminoTitulo = $tituloModel->delete($testIdTitulo);

$crudTituloExito = ($creoTitulo && $leyoTitulo && $actualizoTitulo && $eliminoTitulo);
registrarPrueba(
    $pruebas, $totalPruebas, $pruebasPasadas,
    "Prueba Funcional CRUD Títulos (C-R-U-D completo con FK)",
    $crudTituloExito,
    $crudTituloExito ? "Creación, lectura, edición y eliminación de libro con editorial ejecutadas al 100%" : "Fallo en operación de Título"
);

// ============================================================================
// 10. Prueba Funcional de Venta Incremental (Guardar en Historial y Sumar)
// ============================================================================
$primerLibro = $titulos[0] ?? null;
$primeraTienda = $tiendas[0] ?? null;

$ventaIncrementalExito = false;
$detalleVenta = "";

if ($primerLibro && $primeraTienda) {
    // Consultamos el estado fresco del libro inmediatamente antes de la venta
    $libroFresco = $tituloModel->getById($primerLibro['id_titulo']);
    $ventasAntes = (int)($libroFresco['ventas_anuales'] ?? 0);
    $cantVender = 3;
    
    // Ejecutar venta incremental
    $okVenta = $ventaModel->registrar($primeraTienda['id_tienda'], $primerLibro['id_titulo'], $cantVender, "Auditoría automatizada");
    
    // Volver a consultar el libro después de registrar
    $libroDespues = $tituloModel->getById($primerLibro['id_titulo']);
    $ventasDespues = (int)($libroDespues['ventas_anuales'] ?? 0);
    
    if ($okVenta && $ventasDespues === ($ventasAntes + $cantVender)) {
        $ventaIncrementalExito = true;
        $detalleVenta = "Se registraron {$cantVender} unidades: acumulador aumentó de {$ventasAntes} a {$ventasDespues} y se guardó en el historial";
        
        // Revertimos la venta de prueba para mantener la pureza de los datos
        try {
            $db->exec("UPDATE titulos SET ventas_anuales = {$ventasAntes} WHERE id_titulo = " . $db->quote($primerLibro['id_titulo']));
            $db->exec("DELETE FROM ventas WHERE id_tienda = " . $db->quote($primeraTienda['id_tienda']) . " AND id_titulo = " . $db->quote($primerLibro['id_titulo']) . " AND notas = 'Auditoría automatizada' ORDER BY id_venta DESC LIMIT 1");
        } catch (Exception $e) {}
    } else {
        $detalleVenta = "Fallo: antes era {$ventasAntes}, esperado " . ($ventasAntes + $cantVender) . ", obtenido {$ventasDespues}";
    }
}

registrarPrueba(
    $pruebas, $totalPruebas, $pruebasPasadas,
    "Registro Incremental de Venta (Historial + Suma Automática)",
    $ventaIncrementalExito,
    $detalleVenta
);

$porcentaje = round(($pruebasPasadas / $totalPruebas) * 100);
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-1">Auditoría del Sistema</h1>
        <p class="text-secondary small mb-0">Verificación exhaustiva de base de datos, modelos POO y lógica de negocio.</p>
    </div>
    <div>
        <a href="index.php" class="btn-secondary-action">
            <i class="fa-solid fa-arrow-left fa-xs"></i> Volver al Dashboard
        </a>
    </div>
</div>

<!-- Tarjeta de Resumen General -->
<div class="surface-card p-4 mb-4 text-center">
    <div class="d-inline-flex align-items-center justify-content-center rounded-circle <?php echo ($porcentaje === 100) ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning'; ?> mb-3" style="width: 64px; height: 64px; font-size: 1.75rem;">
        <i class="fa-solid <?php echo ($porcentaje === 100) ? 'fa-circle-check' : 'fa-triangle-exclamation'; ?>"></i>
    </div>
    <h2 class="h4 fw-bold mb-1">
        <?php echo ($porcentaje === 100) ? "¡Auditoría Superada al 100%!" : "Auditoría Parcial ({$porcentaje}%)"; ?>
    </h2>
    <p class="text-secondary small mb-3">
        Se completaron <strong><?php echo $pruebasPasadas; ?> de <?php echo $totalPruebas; ?></strong> pruebas automatizadas con éxito.
    </p>
    <div class="progress" style="height: 10px; max-width: 400px; margin: 0 auto;">
        <div class="progress-bar bg-success" style="width: <?php echo $porcentaje; ?>%;"></div>
    </div>
</div>

<!-- Detalle de Pruebas -->
<div class="surface-card">
    <div class="surface-header">
        <h2 class="surface-title">Resultados de Pruebas Unitarias y de Integración</h2>
    </div>
    <div class="table-responsive">
        <table class="table table-minimal align-middle">
            <thead>
                <tr>
                    <th style="width: 100px;">Estado</th>
                    <th>Componente / Prueba</th>
                    <th>Detalle de Ejecución</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pruebas as $p): ?>
                    <tr>
                        <td>
                            <?php if ($p['exito']): ?>
                                <span class="pill-badge emerald"><i class="fa-solid fa-check me-1"></i> PASS</span>
                            <?php else: ?>
                                <span class="pill-badge bg-danger-subtle text-danger"><i class="fa-solid fa-xmark me-1"></i> FAIL</span>
                            <?php endif; ?>
                        </td>
                        <td class="fw-semibold text-dark">
                            <?php echo htmlspecialchars($p['nombre']); ?>
                        </td>
                        <td class="small text-secondary">
                            <?php echo htmlspecialchars($p['detalle']); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
