<?php
/**
 * Vista: Crear Título (CRUD - Crear)
 * Minimalist Edition
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$database = new Database();
$db = $database->getConnection();
$tituloModel = new Titulo($db);

$publicadores = $tituloModel->getPublicadores();

$errores = [];
$valores = [
    'id_titulo'      => '',
    'titulo'         => '',
    'tipo'           => 'Novela',
    'id_pub'         => '',
    'precio'         => '0.00',
    'avance'         => '0.00',
    'regalias'       => '10',
    'ventas_anuales' => '0',
    'fecha_pub'      => date('Y-m-d'),
    'notas'          => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valores['id_titulo']      = trim($_POST['id_titulo'] ?? '');
    $valores['titulo']         = trim($_POST['titulo'] ?? '');
    $valores['tipo']           = trim($_POST['tipo'] ?? 'General');
    $valores['id_pub']         = trim($_POST['id_pub'] ?? '');
    $valores['precio']         = trim($_POST['precio'] ?? '0');
    $valores['avance']         = trim($_POST['avance'] ?? '0');
    $valores['regalias']       = trim($_POST['regalias'] ?? '0');
    $valores['ventas_anuales'] = trim($_POST['ventas_anuales'] ?? '0');
    $valores['fecha_pub']      = trim($_POST['fecha_pub'] ?? date('Y-m-d'));
    $valores['notas']          = trim($_POST['notas'] ?? '');

    if (empty($valores['id_titulo'])) {
        $errores[] = "El código del libro es obligatorio.";
    } elseif ($tituloModel->exists($valores['id_titulo'])) {
        $errores[] = "Ya existe un libro con el código '{$valores['id_titulo']}'.";
    }

    if (empty($valores['titulo'])) {
        $errores[] = "El título es obligatorio.";
    }

    if (empty($valores['id_pub'])) {
        $errores[] = "Debes seleccionar una editorial.";
    }

    if (!is_numeric($valores['precio']) || (float)$valores['precio'] < 0) {
        $errores[] = "El precio no puede ser negativo.";
    }

    if (empty($errores)) {
        if ($tituloModel->create($valores)) {
            header("Location: index.php?msg=creado");
            exit;
        } else {
            $errores[] = "Error al intentar guardar el libro.";
        }
    }
}

$page_title = "Nuevo Libro - BookManager";
$active_page = "titulos";
$base_url = "../../";

require_once __DIR__ . '/../../includes/header.php';
?>

<div style="max-width: 800px; margin: 0 auto;">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Registrar Nuevo Libro</h1>
            <p class="text-secondary small mb-0">Ingresa los datos para dar de alta una obra en el catálogo.</p>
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
                        <input type="text" class="minimal-input" name="id_titulo" placeholder="Ej: LIB007" maxlength="10" 
                               value="<?php echo htmlspecialchars($valores['id_titulo']); ?>" required>
                    </div>

                    <div class="col-md-8 minimal-form-group">
                        <label class="minimal-label">Título de la Obra <span class="text-danger">*</span></label>
                        <input type="text" class="minimal-input" name="titulo" placeholder="Ej: Don Quijote de la Mancha" maxlength="150" 
                               value="<?php echo htmlspecialchars($valores['titulo']); ?>" required>
                    </div>

                    <div class="col-md-6 minimal-form-group">
                        <label class="minimal-label">Género / Tipo <span class="text-danger">*</span></label>
                        <select class="minimal-select" name="tipo" required>
                            <?php foreach (['Novela', 'Tecnología', 'Fábula', 'Negocios', 'Historia', 'General'] as $t): ?>
                                <option value="<?php echo $t; ?>" <?php echo ($valores['tipo'] === $t) ? 'selected' : ''; ?>>
                                    <?php echo $t; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- SELECT DINÁMICO DE EDITORIALES -->
                    <div class="col-md-6 minimal-form-group">
                        <label class="minimal-label">Editorial (Publicador) <span class="text-danger">*</span></label>
                        <select class="minimal-select" name="id_pub" required>
                            <option value="">-- Seleccionar Editorial --</option>
                            <?php foreach ($publicadores as $pub): ?>
                                <option value="<?php echo htmlspecialchars($pub['id_pub']); ?>" 
                                        <?php echo ($valores['id_pub'] === $pub['id_pub']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($pub['nombre_pub']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3 minimal-form-group">
                        <label class="minimal-label">Precio ($) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" class="minimal-input" name="precio" 
                               value="<?php echo htmlspecialchars($valores['precio']); ?>" required>
                    </div>

                    <div class="col-md-3 minimal-form-group">
                        <label class="minimal-label">Avance ($)</label>
                        <input type="number" step="0.01" min="0" class="minimal-input" name="avance" 
                               value="<?php echo htmlspecialchars($valores['avance']); ?>">
                    </div>

                    <div class="col-md-3 minimal-form-group">
                        <label class="minimal-label">Regalías (%)</label>
                        <input type="number" min="0" max="100" class="minimal-input" name="regalias" 
                               value="<?php echo htmlspecialchars($valores['regalias']); ?>">
                    </div>

                    <div class="col-md-3 minimal-form-group">
                        <label class="minimal-label">Ventas Anuales</label>
                        <input type="number" min="0" class="minimal-input" name="ventas_anuales" 
                               value="<?php echo htmlspecialchars($valores['ventas_anuales']); ?>">
                    </div>

                    <div class="col-md-4 minimal-form-group">
                        <label class="minimal-label">Fecha de Publicación</label>
                        <input type="date" class="minimal-input" name="fecha_pub" 
                               value="<?php echo htmlspecialchars($valores['fecha_pub']); ?>">
                    </div>

                    <div class="col-md-8 minimal-form-group">
                        <label class="minimal-label">Notas o Sinopsis</label>
                        <textarea class="minimal-textarea" name="notas" rows="1" placeholder="Descripción breve..."><?php echo htmlspecialchars($valores['notas']); ?></textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="index.php" class="btn-secondary-action">Cancelar</a>
                    <button type="submit" class="btn-primary-action">
                        <i class="fa-solid fa-check fa-xs"></i>
                        <span>Guardar Libro</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
