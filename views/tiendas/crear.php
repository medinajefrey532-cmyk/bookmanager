<?php
/**
 * Vista: Crear Tienda (CRUD - Crear)
 * Minimalist Edition
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$database = new Database();
$db = $database->getConnection();
$tiendaModel = new Tienda($db);

$errores = [];
$valores = [
    'id_tienda' => '',
    'nombre_tienda' => '',
    'direccion' => '',
    'ciudad' => '',
    'estado' => '',
    'codigo_postal' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valores['id_tienda'] = trim($_POST['id_tienda'] ?? '');
    $valores['nombre_tienda'] = trim($_POST['nombre_tienda'] ?? '');
    $valores['direccion'] = trim($_POST['direccion'] ?? '');
    $valores['ciudad'] = trim($_POST['ciudad'] ?? '');
    $valores['estado'] = trim($_POST['estado'] ?? '');
    $valores['codigo_postal'] = trim($_POST['codigo_postal'] ?? '');

    if (empty($valores['id_tienda'])) {
        $errores[] = "El código / ID de la tienda es obligatorio.";
    } elseif ($tiendaModel->exists($valores['id_tienda'])) {
        $errores[] = "Ya existe una tienda con el código '{$valores['id_tienda']}'.";
    }

    if (empty($valores['nombre_tienda'])) {
        $errores[] = "El nombre de la tienda es obligatorio.";
    }

    if (empty($errores)) {
        if ($tiendaModel->create($valores)) {
            header("Location: index.php?msg=creada");
            exit;
        } else {
            $errores[] = "Error al intentar guardar la tienda.";
        }
    }
}

$page_title = "Nueva Tienda - BookManager";
$active_page = "tiendas";
$base_url = "../../";

require_once __DIR__ . '/../../includes/header.php';
?>

<div style="max-width: 720px; margin: 0 auto;">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Registrar Sucursal</h1>
            <p class="text-secondary small mb-0">Añade una nueva tienda a la red de distribución.</p>
        </div>
        <a href="index.php" class="btn-secondary-action">
            <i class="fa-solid fa-arrow-left fa-xs"></i>
            <span>Volver</span>
        </a>
    </div>

    <?php if (!empty($errores)): ?>
        <div class="alert alert-danger border-0 shadow-sm mb-4" role="alert">
            <ul class="mb-0 ps-3 small">
                <?php foreach ($errores as $err): ?>
                    <li><?php echo htmlspecialchars($err); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="surface-card">
        <div class="p-4">
            <form action="crear.php" method="POST" autocomplete="off">
                <div class="row g-3">
                    <div class="col-md-4 minimal-form-group">
                        <label class="minimal-label">Código ID <span class="text-danger">*</span></label>
                        <input type="text" class="minimal-input" name="id_tienda" placeholder="Ej: TND06" maxlength="10" 
                               value="<?php echo htmlspecialchars($valores['id_tienda']); ?>" required>
                    </div>

                    <div class="col-md-8 minimal-form-group">
                        <label class="minimal-label">Nombre de la Tienda <span class="text-danger">*</span></label>
                        <input type="text" class="minimal-input" name="nombre_tienda" placeholder="Ej: Librería Central" maxlength="100" 
                               value="<?php echo htmlspecialchars($valores['nombre_tienda']); ?>" required>
                    </div>

                    <div class="col-12 minimal-form-group">
                        <label class="minimal-label">Dirección</label>
                        <input type="text" class="minimal-input" name="direccion" placeholder="Ej: Calle Principal #12" maxlength="150" 
                               value="<?php echo htmlspecialchars($valores['direccion']); ?>">
                    </div>

                    <div class="col-md-5 minimal-form-group">
                        <label class="minimal-label">Ciudad</label>
                        <input type="text" class="minimal-input" name="ciudad" placeholder="Ej: Santo Domingo" maxlength="50" 
                               value="<?php echo htmlspecialchars($valores['ciudad']); ?>">
                    </div>

                    <div class="col-md-4 minimal-form-group">
                        <label class="minimal-label">Estado / Provincia</label>
                        <input type="text" class="minimal-input" name="estado" placeholder="Ej: Distrito Nacional" maxlength="50" 
                               value="<?php echo htmlspecialchars($valores['estado']); ?>">
                    </div>

                    <div class="col-md-3 minimal-form-group">
                        <label class="minimal-label">Código Postal</label>
                        <input type="text" class="minimal-input" name="codigo_postal" placeholder="Ej: 10101" maxlength="15" 
                               value="<?php echo htmlspecialchars($valores['codigo_postal']); ?>">
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="index.php" class="btn-secondary-action">Cancelar</a>
                    <button type="submit" class="btn-primary-action">
                        <i class="fa-solid fa-check fa-xs"></i>
                        <span>Guardar Tienda</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
