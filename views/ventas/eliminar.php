<?php
/**
 * ============================================================================
 * CONTROLADOR: Eliminar Venta (views/ventas/eliminar.php)
 * ============================================================================
 * Elimina una línea de venta específica en 'detalle_venta' por su clave
 * compuesta (id_tienda, num_orden, id_titulo) y descuenta la cantidad de
 * 'titulos.total_ventas'.
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Venta.php';

$database = new Database();
$db = $database->getConnection();
$ventaModel = new Venta($db);

$id_tienda = trim($_GET['tienda'] ?? '');
$num_orden = trim($_GET['orden'] ?? '');
$id_titulo = trim($_GET['titulo'] ?? '');
$return    = $_GET['return'] ?? 'dashboard';
$ref       = $_GET['ref'] ?? '';

if (!empty($id_tienda) && !empty($num_orden) && !empty($id_titulo)) {
    $ventaModel->delete($id_tienda, $num_orden, $id_titulo);
}

switch ($return) {
    case 'libro':
        header("Location: ../titulos/historial.php?id=" . urlencode($ref) . "&msg=venta_eliminada");
        break;
    case 'tienda':
        header("Location: ../tiendas/historial.php?id=" . urlencode($ref) . "&msg=venta_eliminada");
        break;
    default:
        header("Location: ../../index.php?msg=venta_eliminada");
        break;
}
exit;
