<?php
/**
 * Vista: Editar Tienda (CRUD - Actualizar)
 * Minimalist Edition
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$database = new Database();
$db = $database->getConnection();
$tiendaModel = new Tienda($db);

$id = trim($_GET['id'] ?? '');

if (empty($id)) {
    header("Location: index.php");
    exit;
}

$tienda = $tiendaModel->getById($id);

if (!$tienda) {
    header("Location: index.php");
    exit;
}

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = [
        'nombre_tienda' => trim($_POST['nombre_tienda'] ?? ''),
        'direccion'     => trim($_POST['direccion'] ?? ''),
        'ciudad'        => trim($_POST['ciudad'] ?? ''),
        'estado'        => trim($_POST['estado'] ?? ''),
        'codigo_postal' => trim($_POST['codigo_postal'] ?? '')
    ];

    if (empty($datos['nombre_tienda'])) {
        $errores[] = "El nombre de la tienda es obligatorio.";
    }

    if (empty($errores)) {
        if ($tiendaModel->update($id, $datos)) {
            header("Location: index.php?msg=actualizada");
            exit;
        } else {
            $errores[] = "No se pudieron guardar los cambios.";
        }
    } else {
        $tienda = array_merge($tienda, $datos);
    }
}

$page_title = "Editar Tienda - BookManager";
$active_page = "tiendas";
$base_url = "../../";

require_once __DIR__ . '/../../includes/header.php';
?>

<div style="max-width: 720px; margin: 0 auto;">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Editar Sucursal</h1>
            <p class="text-secondary small mb-0">Modifica los datos de la tienda seleccionada.</p>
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
            <form action="editar.php?id=<?php echo urlencode($id); ?>" method="POST" autocomplete="off">
                <div class="row g-3">
                    <div class="col-md-4 minimal-form-group">
                        <label class="minimal-label">Código ID</label>
                        <input type="text" class="minimal-input" value="<?php echo htmlspecialchars($tienda['id_tienda']); ?>" readonly>
                    </div>

                    <div class="col-md-8 minimal-form-group">
                        <label class="minimal-label">Nombre de la Tienda <span class="text-danger">*</span></label>
                        <input type="text" class="minimal-input" name="nombre_tienda" maxlength="100" 
                               value="<?php echo htmlspecialchars($tienda['nombre_tienda']); ?>" required>
                    </div>

                    <div class="col-12 minimal-form-group">
                        <label class="minimal-label">Dirección</label>
                        <input type="text" class="minimal-input" name="direccion" maxlength="150" 
                               value="<?php echo htmlspecialchars($tienda['direccion'] ?? ''); ?>">
                    </div>

                    <div class="col-md-5 minimal-form-group">
                        <label class="minimal-label">Ciudad</label>
                        <input type="text" class="minimal-input" name="ciudad" maxlength="50" 
                               value="<?php echo htmlspecialchars($tienda['ciudad'] ?? ''); ?>">
                    </div>

                    <div class="col-md-4 minimal-form-group">
                        <label class="minimal-label">Estado / Provincia</label>
                        <input type="text" class="minimal-input" name="estado" maxlength="50" 
                               value="<?php echo htmlspecialchars($tienda['estado'] ?? ''); ?>">
                    </div>

                    <div class="col-md-3 minimal-form-group">
                        <label class="minimal-label">Código Postal</label>
                        <input type="text" class="minimal-input" name="codigo_postal" maxlength="15" 
                               value="<?php echo htmlspecialchars($tienda['codigo_postal'] ?? ''); ?>">
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="index.php" class="btn-secondary-action">Cancelar</a>
                    <button type="submit" class="btn-primary-action">
                        <i class="fa-solid fa-check fa-xs"></i>
                        <span>Actualizar Cambios</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
