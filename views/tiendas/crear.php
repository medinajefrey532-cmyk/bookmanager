<?php
/**
 * Vista: Crear Tienda (CRUD - Crear)
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$database = new Database();
$db = $database->getConnection();
$tiendaModel = new Tienda($db);

$errores = [];
$valores = [
    'id_tienda'     => '',
    'nombre_tienda' => '',
    'direcc_tienda' => '',
    'ciudad'        => '',
    'estado'        => '',
    'pais'          => 'USA',
    'cod_postal'    => '',
    'terminos'      => 'Net 30'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valores['id_tienda']     = trim($_POST['id_tienda'] ?? '');
    $valores['nombre_tienda'] = trim($_POST['nombre_tienda'] ?? '');
    $valores['direcc_tienda'] = trim($_POST['direcc_tienda'] ?? '');
    $valores['ciudad']        = trim($_POST['ciudad'] ?? '');
    $valores['estado']        = trim($_POST['estado'] ?? '');
    $valores['pais']          = trim($_POST['pais'] ?? 'USA');
    $valores['cod_postal']    = trim($_POST['cod_postal'] ?? '');
    $valores['terminos']      = trim($_POST['terminos'] ?? 'Net 30');

    if (empty($valores['id_tienda'])) {
        $errores[] = "El código / ID de la tienda es obligatorio (máximo 4 caracteres).";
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
                        <input type="text" class="minimal-input" name="id_tienda" placeholder="Ej: 9010" maxlength="4" 
                               value="<?php echo htmlspecialchars($valores['id_tienda']); ?>" required>
                    </div>

                    <div class="col-md-8 minimal-form-group">
                        <label class="minimal-label">Nombre de la Tienda <span class="text-danger">*</span></label>
                        <input type="text" class="minimal-input" name="nombre_tienda" placeholder="Ej: Librería Central" maxlength="40" 
                               value="<?php echo htmlspecialchars($valores['nombre_tienda']); ?>" required>
                    </div>

                    <div class="col-12 minimal-form-group">
                        <label class="minimal-label">Dirección</label>
                        <input type="text" class="minimal-input" name="direcc_tienda" placeholder="Ej: 123 Main St." maxlength="40" 
                               value="<?php echo htmlspecialchars($valores['direcc_tienda']); ?>">
                    </div>

                    <div class="col-md-4 minimal-form-group">
                        <label class="minimal-label">Ciudad</label>
                        <input type="text" class="minimal-input" name="ciudad" placeholder="Ej: Seattle" maxlength="15" 
                               value="<?php echo htmlspecialchars($valores['ciudad']); ?>">
                    </div>

                    <div class="col-md-2 minimal-form-group">
                        <label class="minimal-label">Estado</label>
                        <input type="text" class="minimal-input" name="estado" placeholder="WA" maxlength="2" 
                               value="<?php echo htmlspecialchars($valores['estado']); ?>">
                    </div>

                    <div class="col-md-2 minimal-form-group">
                        <label class="minimal-label">País</label>
                        <input type="text" class="minimal-input" name="pais" placeholder="USA" maxlength="3" 
                               value="<?php echo htmlspecialchars($valores['pais']); ?>">
                    </div>

                    <div class="col-md-2 minimal-form-group">
                        <label class="minimal-label">C.P.</label>
                        <input type="text" class="minimal-input" name="cod_postal" placeholder="98056" maxlength="5" 
                               value="<?php echo htmlspecialchars($valores['cod_postal']); ?>">
                    </div>

                    <div class="col-md-2 minimal-form-group">
                        <label class="minimal-label">Términos</label>
                        <input type="text" class="minimal-input" name="terminos" placeholder="Net 30" maxlength="6" 
                               value="<?php echo htmlspecialchars($valores['terminos']); ?>">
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
