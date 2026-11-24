<?php
/**
 * Vista: Eliminar Título (CRUD - Eliminar)
 * Minimalist Edition
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$database = new Database();
$db = $database->getConnection();
$tituloModel = new Titulo($db);

$id = trim($_GET['id'] ?? ($_POST['id_titulo'] ?? ''));

if (empty($id)) {
    header("Location: index.php");
    exit;
}

$libro = $tituloModel->getById($id);

if (!$libro) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($tituloModel->delete($id)) {
        header("Location: index.php?msg=eliminado");
        exit;
    } else {
        header("Location: index.php?msg=error");
        exit;
    }
}

$page_title = "Eliminar Libro - BookManager";
$active_page = "titulos";
$base_url = "../../";

require_once __DIR__ . '/../../includes/header.php';
?>

<div style="max-width: 540px; margin: 40px auto;">
    <div class="surface-card p-4 text-center">
        <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger-subtle text-danger mb-3" style="width: 48px; height: 48px; font-size: 1.25rem;">
            <i class="fa-solid fa-trash-can"></i>
        </div>

        <h1 class="h5 fw-bold mb-2">¿Eliminar este libro?</h1>
        <p class="text-secondary small mb-4">
            Esta acción eliminará de forma permanente la obra del inventario general.
        </p>

        <div class="bg-light p-3 rounded-3 text-start small mb-4 border">
            <div class="row g-2">
                <div class="col-4 text-muted">Código:</div>
                <div class="col-8 font-monospace fw-semibold"><?php echo htmlspecialchars($libro['id_titulo']); ?></div>

                <div class="col-4 text-muted">Título:</div>
                <div class="col-8 fw-semibold text-dark"><?php echo htmlspecialchars($libro['titulo']); ?></div>

                <div class="col-4 text-muted">Editorial:</div>
                <div class="col-8 text-secondary"><?php echo htmlspecialchars($libro['editorial'] ?? 'Sin Editorial'); ?></div>

                <div class="col-4 text-muted">Precio:</div>
                <div class="col-8 fw-semibold text-dark">$<?php echo number_format((float)$libro['precio'], 2); ?></div>
            </div>
        </div>

        <form action="eliminar.php" method="POST">
            <input type="hidden" name="id_titulo" value="<?php echo htmlspecialchars($id); ?>">
            <div class="d-flex justify-content-center gap-2">
                <a href="index.php" class="btn-secondary-action">Cancelar</a>
                <button type="submit" class="btn btn-danger btn-sm px-3 fw-semibold">Confirmar Eliminación</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
