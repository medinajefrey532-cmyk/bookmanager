<?php
/**
 * ============================================================================
 * CONTROLADOR: Eliminar Venta (views/ventas/eliminar.php)
 * ============================================================================
 * Elimina una transacción específica del historial y descuenta automáticamente
 * la cantidad del acumulador de ventas del libro.
 */

// Esta línea incluye la configuración de la base de datos
require_once __DIR__ . '/../../config/database.php';

// Esta línea incluye el modelo de Ventas
require_once __DIR__ . '/../../models/Venta.php';

// Esta línea inicializa la conexión PDO
$database = new Database();
$db = $database->getConnection();

// Esta línea instancia el modelo
$ventaModel = new Venta($db);

// Estas líneas capturan los parámetros enviados por GET
$id_venta = (int)($_GET['id'] ?? 0);
$return   = $_GET['return'] ?? 'dashboard';
$ref      = $_GET['ref'] ?? '';

// Si el ID es válido, procesar la eliminación
if ($id_venta > 0) {
    $ventaModel->delete($id_venta);
}

// Redireccionar al origen adecuado con mensaje de éxito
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
