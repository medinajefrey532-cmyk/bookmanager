<?php
/**
 * Vista: Eliminar Tienda (CRUD - Eliminar)
 * Minimalist Edition
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$database = new Database();
$db = $database->getConnection();
$tiendaModel = new Tienda($db);

$id = trim($_GET['id'] ?? ($_POST['id_tienda'] ?? ''));

if (empty($id)) {
    header("Location: index.php");
    exit;
}

$tienda = $tiendaModel->getById($id);

if (!$tienda) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($tiendaModel->delete($id)) {
        header("Location: index.php?msg=eliminada");
        exit;
    } else {
        header("Location: index.php?msg=error");
        exit;
    }
}

$page_title = "Eliminar Tienda - BookManager";
$active_page = "tiendas";
$base_url = "../../";

require_once __DIR__ . '/../../includes/header.php';
?>

<div style="max-width: 540px; margin: 40px auto;">
    <div class="surface-card p-4 text-center">
        <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger-subtle text-danger mb-3" style="width: 48px; height: 48px; font-size: 1.25rem;">
            <i class="fa-solid fa-trash-can"></i>
        </div>

        <h1 class="h5 fw-bold mb-2">¿Eliminar esta sucursal?</h1>
        <p class="text-secondary small mb-4">
            Esta acción eliminará de forma permanente la tienda del catálogo de distribución.
        </p>

        <div class="bg-light p-3 rounded-3 text-start small mb-4 border">
            <div class="row g-2">
                <div class="col-4 text-muted">Código:</div>
                <div class="col-8 font-monospace fw-semibold"><?php echo htmlspecialchars($tienda['id_tienda']); ?></div>

                <div class="col-4 text-muted">Nombre:</div>
                <div class="col-8 fw-semibold text-dark"><?php echo htmlspecialchars($tienda['nombre_tienda']); ?></div>

                <div class="col-4 text-muted">Ubicación:</div>
                <div class="col-8 text-secondary"><?php echo htmlspecialchars($tienda['ciudad'] ?: 'No especificada'); ?></div>
            </div>
        </div>

        <form action="eliminar.php" method="POST">
            <input type="hidden" name="id_tienda" value="<?php echo htmlspecialchars($id); ?>">
            <div class="d-flex justify-content-center gap-2">
                <a href="index.php" class="btn-secondary-action">Cancelar</a>
                <button type="submit" class="btn btn-danger btn-sm px-3 fw-semibold">Confirmar Eliminación</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
