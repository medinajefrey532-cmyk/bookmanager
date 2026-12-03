<?php
/**
 * ============================================================================
 * VISTA: Registrar Venta (views/ventas/crear.php)
 * ============================================================================
 * Esta página permite ingresar una venta por teclado (tienda, libro y cantidad).
 * Guarda el registro en el historial y automáticamente SUMA la cantidad
 * vendida al acumulador del libro en la base de datos.
 */

// Esta línea incluye la conexión a la base de datos
require_once __DIR__ . '/../../config/database.php';

// Esta línea incluye los modelos necesarios
require_once __DIR__ . '/../../models/Tienda.php';
require_once __DIR__ . '/../../models/Titulo.php';
require_once __DIR__ . '/../../models/Venta.php';

// Esta línea inicializa la conexión
$database = new Database();
$db = $database->getConnection();

// Estas líneas crean las instancias de los modelos
$tiendaModel = new Tienda($db);
$tituloModel = new Titulo($db);
$ventaModel = new Venta($db);

// Estas líneas cargan las tiendas y libros para los selectores
$tiendas = $tiendaModel->getAll();
$libros = $tituloModel->getAll();

// Estas líneas permiten preseleccionar una tienda o libro si viene por la URL
$id_tienda_pre = $_GET['tienda'] ?? '';
$id_titulo_pre = $_GET['libro'] ?? '';

$errores = [];

// Esta condición procesa el formulario cuando se envía por método POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Estas líneas capturan los datos enviados por teclado
    $id_tienda = trim($_POST['id_tienda'] ?? '');
    $id_titulo = trim($_POST['id_titulo'] ?? '');
    $cantidad  = (int)($_POST['cantidad'] ?? 0);
    $descuento = (int)($_POST['descuento'] ?? 0);

    // Esta validación comprueba que se elija una tienda
    if (empty($id_tienda)) {
        $errores[] = "Debes seleccionar la tienda donde se realiza la venta.";
    }

    // Esta validación comprueba que se elija un libro
    if (empty($id_titulo)) {
        $errores[] = "Debes seleccionar el libro vendido.";
    }

    // Esta validación comprueba que la cantidad ingresada por teclado sea mayor a 0
    if ($cantidad <= 0) {
        $errores[] = "La cantidad vendida debe ser al menos 1 unidad.";
    }

    // Esta condición procede a registrar si no hay errores
    if (empty($errores)) {
        // Esta línea guarda la venta en el historial (ventas + detalle_venta) y suma la cantidad al libro
        if ($ventaModel->registrar($id_tienda, $id_titulo, $cantidad, $descuento)) {
            // Esta línea redirige al Dashboard mostrando confirmación
            header("Location: ../../index.php?msg=venta_registrada");
            exit;
        } else {
            $errores[] = "Ocurrió un error al procesar la venta en la base de datos.";
        }
    }
}

// Variables de encabezado
$page_title = "Registrar Venta - BookManager";
$active_page = "ventas";
$base_url = "../../";

// Esta línea incluye el encabezado visual
require_once __DIR__ . '/../../includes/header.php';
?>

<div style="max-width: 650px; margin: 0 auto;">
    <!-- Encabezado de la página -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Registrar Nueva Venta</h1>
            <p class="text-secondary small mb-0">Ingresa la cantidad vendida. Se sumará automáticamente al libro y quedará en el historial.</p>
        </div>
        <a href="../../index.php" class="btn-secondary-action">
            <i class="fa-solid fa-arrow-left fa-xs"></i>
            <span>Volver</span>
        </a>
    </div>

    <!-- Mensajes de error si falló alguna validación -->
    <?php if (!empty($errores)): ?>
        <div class="alert alert-danger border-0 shadow-sm mb-4" role="alert">
            <ul class="mb-0 ps-3 small">
                <?php foreach ($errores as $err): ?>
                    <li><?php echo htmlspecialchars($err); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Formulario de Registro de Venta -->
    <div class="surface-card">
        <div class="p-4">
            <form action="crear.php" method="POST" autocomplete="off">
                <!-- Selector de Tienda -->
                <div class="minimal-form-group">
                    <label class="minimal-label">Sucursal / Tienda <span class="text-danger">*</span></label>
                    <select class="minimal-select" name="id_tienda" required>
                        <option value="">-- Seleccionar Tienda --</option>
                        <?php foreach ($tiendas as $t): ?>
                            <option value="<?php echo htmlspecialchars($t['id_tienda']); ?>" <?php echo ($id_tienda_pre === $t['id_tienda']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($t['nombre_tienda'] . ' - ' . $t['ciudad']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Selector de Libro -->
                <div class="minimal-form-group">
                    <label class="minimal-label">Libro a Vender <span class="text-danger">*</span></label>
                    <select class="minimal-select" name="id_titulo" required>
                        <option value="">-- Seleccionar Libro --</option>
                        <?php foreach ($libros as $b): ?>
                            <option value="<?php echo htmlspecialchars($b['id_titulo']); ?>" <?php echo ($id_titulo_pre === $b['id_titulo']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($b['titulo'] . ' ($' . number_format($b['precio'], 2) . ') - Ventas actuales: ' . $b['total_ventas']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Cantidad ingresada por teclado -->
                <div class="minimal-form-group">
                    <label class="minimal-label">Cantidad Vendida (Se sumará automáticamente) <span class="text-danger">*</span></label>
                    <input type="number" min="1" step="1" class="minimal-input" name="cantidad" value="1" placeholder="Ej: 5" required>
                    <small class="text-muted d-block mt-1">Este número se sumará al inventario de ventas que ya tenía el libro.</small>
                </div>

                <!-- Descuento opcional (%) -->
                <div class="minimal-form-group">
                    <label class="minimal-label">Descuento Aplicado (%)</label>
                    <input type="number" min="0" max="100" step="1" class="minimal-input" name="descuento" value="0" placeholder="Ej: 10">
                </div>

                <!-- Botones de acción -->
                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="../../index.php" class="btn-secondary-action">Cancelar</a>
                    <button type="submit" class="btn-primary-action">
                        <i class="fa-solid fa-cart-shopping fa-xs"></i>
                        <span>Procesar y Sumar Venta</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
