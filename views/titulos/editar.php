<?php
/**
 * Vista: Editar Título (CRUD - Actualizar)
 * Minimalist Edition
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$database = new Database();
$db = $database->getConnection();
$tituloModel = new Titulo($db);

$id = trim($_GET['id'] ?? '');

if (empty($id)) {
    header("Location: index.php");
    exit;
}

$libro = $tituloModel->getById($id);

if (!$libro) {
    header("Location: index.php");
    exit;
}

$publicadores = $tituloModel->getPublicadores();
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = [
        'titulo'         => trim($_POST['titulo'] ?? ''),
        'tipo'           => trim($_POST['tipo'] ?? 'General'),
        'id_pub'         => trim($_POST['id_pub'] ?? ''),
        'precio'         => trim($_POST['precio'] ?? '0'),
        'avance'         => trim($_POST['avance'] ?? '0'),
        'regalias'       => trim($_POST['regalias'] ?? '0'),
        'ventas_anuales' => trim($_POST['ventas_anuales'] ?? '0'),
        'fecha_pub'      => trim($_POST['fecha_pub'] ?? date('Y-m-d')),
        'notas'          => trim($_POST['notas'] ?? '')
    ];

    if (empty($datos['titulo'])) {
        $errores[] = "El título de la obra es obligatorio.";
    }

    if (empty($datos['id_pub'])) {
        $errores[] = "Debes seleccionar una editorial.";
    }

    if (!is_numeric($datos['precio']) || (float)$datos['precio'] < 0) {
        $errores[] = "El precio no puede ser negativo.";
    }

    if (empty($errores)) {
        if ($tituloModel->update($id, $datos)) {
            header("Location: index.php?msg=actualizado");
            exit;
        } else {
            $errores[] = "Ocurrió un error al actualizar los datos.";
        }
    } else {
        $libro = array_merge($libro, $datos);
    }
}

$page_title = "Editar Libro - BookManager";
$active_page = "titulos";
$base_url = "../../";

require_once __DIR__ . '/../../includes/header.php';
?>

<div style="max-width: 800px; margin: 0 auto;">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Editar Obra</h1>
            <p class="text-secondary small mb-0">Actualiza los datos del libro seleccionado.</p>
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
                        <input type="text" class="minimal-input" value="<?php echo htmlspecialchars($libro['id_titulo']); ?>" readonly>
                    </div>

                    <div class="col-md-8 minimal-form-group">
                        <label class="minimal-label">Título de la Obra <span class="text-danger">*</span></label>
                        <input type="text" class="minimal-input" name="titulo" maxlength="150" 
                               value="<?php echo htmlspecialchars($libro['titulo']); ?>" required>
                    </div>

                    <div class="col-md-6 minimal-form-group">
                        <label class="minimal-label">Género / Tipo <span class="text-danger">*</span></label>
                        <select class="minimal-select" name="tipo" required>
                            <?php foreach (['Novela', 'Tecnología', 'Fábula', 'Negocios', 'Historia', 'General'] as $t): ?>
                                <option value="<?php echo $t; ?>" <?php echo ($libro['tipo'] === $t) ? 'selected' : ''; ?>>
                                    <?php echo $t; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 minimal-form-group">
                        <label class="minimal-label">Editorial (Publicador) <span class="text-danger">*</span></label>
                        <select class="minimal-select" name="id_pub" required>
                            <option value="">-- Seleccionar Editorial --</option>
                            <?php foreach ($publicadores as $pub): ?>
                                <option value="<?php echo htmlspecialchars($pub['id_pub']); ?>" 
                                        <?php echo ($libro['id_pub'] === $pub['id_pub']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($pub['nombre_pub']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3 minimal-form-group">
                        <label class="minimal-label">Precio ($) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" class="minimal-input" name="precio" 
                               value="<?php echo htmlspecialchars($libro['precio']); ?>" required>
                    </div>

                    <div class="col-md-3 minimal-form-group">
                        <label class="minimal-label">Avance ($)</label>
                        <input type="number" step="0.01" min="0" class="minimal-input" name="avance" 
                               value="<?php echo htmlspecialchars($libro['avance'] ?? '0'); ?>">
                    </div>

                    <div class="col-md-3 minimal-form-group">
                        <label class="minimal-label">Regalías (%)</label>
                        <input type="number" min="0" max="100" class="minimal-input" name="regalias" 
                               value="<?php echo htmlspecialchars($libro['regalias'] ?? '0'); ?>">
                    </div>

                    <div class="col-md-3 minimal-form-group">
                        <label class="minimal-label">Ventas Anuales</label>
                        <input type="number" min="0" class="minimal-input" name="ventas_anuales" 
                               value="<?php echo htmlspecialchars($libro['ventas_anuales'] ?? '0'); ?>">
                    </div>

                    <div class="col-md-4 minimal-form-group">
                        <label class="minimal-label">Fecha de Publicación</label>
                        <input type="date" class="minimal-input" name="fecha_pub" 
                               value="<?php echo htmlspecialchars($libro['fecha_pub'] ?? date('Y-m-d')); ?>">
                    </div>

                    <div class="col-md-8 minimal-form-group">
                        <label class="minimal-label">Notas o Sinopsis</label>
                        <textarea class="minimal-textarea" name="notas" rows="1"><?php echo htmlspecialchars($libro['notas'] ?? ''); ?></textarea>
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
