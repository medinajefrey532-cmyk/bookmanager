<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: text/plain; charset=utf-8');

require_once __DIR__ . '/config/database.php';

echo "=== DIAGNÓSTICO Y REPARACIÓN EN VIVO DE BASE DE DATOS ===\n\n";

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    die("ERROR: No se pudo conectar a la base de datos MySQL.\n");
}
echo "1. Conexión PDO exitosa.\n\n";

// Ver estructura de ventas
echo "2. Estructura de tabla 'ventas':\n";
try {
    $cols = $db->query("DESCRIBE ventas")->fetchAll();
    foreach ($cols as $c) {
        echo "   - {$c['Field']} ({$c['Type']}) " . ($c['Null'] == 'NO' ? 'NOT NULL' : 'NULL') . "\n";
    }
} catch (Exception $e) {
    echo "   ERROR: " . $e->getMessage() . "\n";
}
echo "\n";

// Conteo actual en ventas
$cnt = (int)$db->query("SELECT COUNT(*) FROM ventas")->fetchColumn();
echo "3. Cantidad de registros actuales en 'ventas': {$cnt}\n\n";

// Si es menor a 10, insertar el lote maestro
if ($cnt < 10) {
    echo "4. Insertando historial de transacciones entrelazado...\n";
    $sql = "
        INSERT INTO `ventas` (`id_tienda`, `id_titulo`, `cantidad`, `precio_unitario`, `total`, `fecha_venta`, `notas`) VALUES
        ('TND01', 'LIB001', 25, 850.00, 21250.00, '2026-11-12 10:00:00', 'Lote inicial distribución Cuesta Lincoln'),
        ('TND02', 'LIB001', 15, 850.00, 12750.00, '2026-11-14 11:30:00', 'Venta en feria de Santiago'),
        ('TND02', 'LIB002', 30, 550.00, 16500.00, '2026-11-15 15:45:00', 'Pedido colegios del Cibao'),
        ('TND03', 'LIB003', 40, 1200.00, 48000.00, '2026-11-16 09:15:00', 'Adquisición Facultad de Ciencias UASD'),
        ('TND04', 'LIB004', 20, 1100.00, 22000.00, '2026-11-17 14:20:00', 'Venta corporativa zona este'),
        ('TND05', 'LIB005', 50, 450.00, 22500.00, '2026-11-18 16:00:00', 'Venta especial Zona Colonial'),
        ('TND01', 'LIB005', 35, 450.00, 15750.00, '2026-11-19 12:10:00', 'Festival de literatura juvenil'),
        ('TND05', 'LIB006', 15, 480.00, 7200.00, '2026-11-20 17:30:00', 'Exhibición histórica El Conde'),
        ('TND04', 'LIB002', 18, 550.00, 9900.00, '2026-11-21 11:00:00', 'Reposición sucursal San Isidro'),
        ('TND03', 'LIB004', 10, 1100.00, 11000.00, '2026-11-22 13:40:00', 'Taller de MySQL avanzado')
    ";
    try {
        $db->exec($sql);
        echo "   -> Inserción exitosa de 10 transacciones.\n";
    } catch (Exception $e) {
        echo "   -> ERROR en inserción: " . $e->getMessage() . "\n";
    }
} else {
    echo "4. Ya existen {$cnt} ventas registradas.\n";
}
echo "\n";

// Comprobación de libros y su historial
echo "5. Verificación de Historial por Libro:\n";
$libros = $db->query("SELECT id_titulo, titulo FROM titulos ORDER BY id_titulo")->fetchAll();
foreach ($libros as $b) {
    $c = (int)$db->query("SELECT COUNT(*) FROM ventas WHERE id_titulo = " . $db->quote($b['id_titulo']))->fetchColumn();
    echo "   - [{$b['id_titulo']}] {$b['titulo']}: {$c} ventas\n";
}
echo "\n";

// Comprobación de tiendas y su historial
echo "6. Verificación de Historial por Tienda:\n";
$tiendas = $db->query("SELECT id_tienda, nombre_tienda FROM tiendas ORDER BY id_tienda")->fetchAll();
foreach ($tiendas as $t) {
    $c = (int)$db->query("SELECT COUNT(*) FROM ventas WHERE id_tienda = " . $db->quote($t['id_tienda']))->fetchColumn();
    echo "   - [{$t['id_tienda']}] {$t['nombre_tienda']}: {$c} ventas\n";
}

// Comprobación de VentaModel
echo "7. Probando Venta::getHistorialByTitulo('LIB001'):\n";
require_once __DIR__ . '/models/Venta.php';
$vModel = new Venta($db);
try {
    $res = $vModel->getHistorialByTitulo('LIB001');
    echo "   Resultado count: " . count($res) . "\n";
    if (empty($res)) {
        // Intentar consulta manual para capturar el error exacto
        $sql = "SELECT v.id_venta, v.cantidad, v.precio_unitario, v.total, v.fecha_venta, v.notas,
                       COALESCE(t.nombre_tienda, v.id_tienda) AS nombre_tienda, 
                       COALESCE(t.ciudad, '') AS ciudad
                FROM ventas v
                LEFT JOIN tiendas t ON v.id_tienda = t.id_tienda
                WHERE v.id_titulo = 'LIB001'
                ORDER BY v.fecha_venta DESC";
        $manual = $db->query($sql)->fetchAll();
        echo "   Manual count: " . count($manual) . "\n";
    } else {
        echo "   Primera venta: Tienda " . $res[0]['nombre_tienda'] . ", Cant: " . $res[0]['cantidad'] . "\n";
    }
} catch (Exception $e) {
    echo "   ERROR: " . $e->getMessage() . "\n";
}

// Sincronizar columna ventas_anuales en titulos
echo "8. Sincronizando titulos.ventas_anuales con el historial de ventas...\n";
try {
    $db->exec("
        UPDATE titulos t 
        SET t.ventas_anuales = COALESCE(
            (SELECT SUM(v.cantidad) FROM ventas v WHERE v.id_titulo = t.id_titulo),
            0
        )
    ");
    echo "   -> Sincronización exitosa.\n";
    $librosSync = $db->query("SELECT id_titulo, titulo, precio, ventas_anuales FROM titulos ORDER BY id_titulo")->fetchAll();
    foreach ($librosSync as $ls) {
        $dinero = $ls['precio'] * $ls['ventas_anuales'];
        echo "   - [{$ls['id_titulo']}] {$ls['titulo']}: {$ls['ventas_anuales']} copias vendidas = $" . number_format($dinero, 2) . "\n";
    }
} catch (Exception $e) {
    echo "   ERROR: " . $e->getMessage() . "\n";
}

echo "\n=== PROCESO COMPLETADO ===\n";
