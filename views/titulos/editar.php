<?php
/**
 * ============================================================================
 * VISTA: Editar Título (views/titulos/editar.php)
 * ============================================================================
 * Permite modificar los datos de un libro existente en la base de datos.
 * Carga los valores actuales y permite guardar los cambios con PDO.
 */

// Esta línea incluye la configuración de la base de datos
require_once __DIR__ . '/../../config/database.php';

// Esta línea incluye la clase del modelo Titulo
require_once __DIR__ . '/../../models/Titulo.php';

// Esta línea crea la instancia de conexión
$database = new Database();

// Esta línea obtiene el objeto PDO activo
$db = $database->getConnection();

// Esta línea crea el objeto modelo de Titulo
$tituloModel = new Titulo($db);

// Esta línea captura el código del libro a editar desde la URL
$id = trim($_GET['id'] ?? '');

// Si no se proporcionó un ID, redirige al catálogo
if (empty($id)) {
    header("Location: index.php");
    exit;
}

// Esta línea consulta los datos actuales del libro
$libro = $tituloModel->getById($id);

// Si el libro no existe en la base de datos, redirige
if (!$libro) {
    header("Location: index.php");
    exit;
}

// Esta línea consulta la lista de editoriales para el <select>
$publicadores = $tituloModel->getPublicadores();

// Esta línea inicializa el arreglo de errores
$errores = [];

// Esta condición procesa el formulario cuando se envía por método POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Estas líneas capturan los nuevos valores digitados
    $datos = [
        'titulo'       => trim($_POST['titulo'] ?? ''),
        'tipo'         => trim($_POST['tipo'] ?? 'business'),
        'id_pub'       => trim($_POST['id_pub'] ?? ''),
        'precio'       => trim($_POST['precio'] ?? '0'),
        'avance'       => trim($_POST['avance'] ?? '0'),
        'contrato'     => trim($_POST['contrato'] ?? '1'),
        'total_ventas' => trim($_POST['total_ventas'] ?? '0'),
        'fecha_pub'    => trim($_POST['fecha_pub'] ?? date('Y-m-d')),
        'notas'        => trim($_POST['notas'] ?? '')
    ];

    // Esta validación comprueba que el título no esté vacío
    if (empty($datos['titulo'])) {
        $errores[] = "El título de la obra es obligatorio.";
    }

    // Esta validación comprueba que se elija una editorial
    if (empty($datos['id_pub'])) {
        $errores[] = "Debes seleccionar una editorial válida.";
    }

    // Esta validación comprueba que el precio no sea negativo
    if (!is_numeric($datos['precio']) || (float)$datos['precio'] < 0) {
        $errores[] = "El precio del libro no puede ser negativo.";
    }

    // Esta condición guarda los cambios si no hubo errores
    if (empty($errores)) {
        // Esta línea ejecuta el método update() del modelo
        if ($tituloModel->update($id, $datos)) {
            // Esta línea redirige al listado con mensaje de confirmación
            header("Location: index.php?msg=actualizado");
            exit;
        } else {
            $errores[] = "Ocurrió un error al actualizar los datos en MySQL.";
        }
    } else {
        // En caso de error, conserva lo que el usuario digitó
        $libro = array_merge($libro, $datos);
    }
}

// Variables de encabezado
$page_title = "Editar Libro - BookManager";
$active_page = "titulos";
$base_url = "../../";

// Esta línea incluye el encabezado visual
require_once __DIR__ . '/../../includes/header.php';
?>

<div style="max-width: 800px; margin: 0 auto;">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Editar Obra</h1>
            <p class="text-secondary small mb-0">Actualiza los datos del libro seleccionado.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <!-- Acceso al historial de este libro -->
            <a href="historial.php?id=<?php echo urlencode($id); ?>" class="btn-secondary-action">
                <i class="fa-solid fa-clock-rotate-left fa-xs"></i>
                <span>Ver Historial</span>
            </a>
            <a href="index.php" class="btn-secondary-action">
                <i class="fa-solid fa-arrow-left fa-xs"></i>
                <span>Volver</span>
            </a>
        </div>
    </div>

    <!-- Muestra errores de validación si existen -->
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
                        <label class="minimal-label">Código ID (No modificable)</label>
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
                        <label class="minimal-label">Contrato</label>
                        <select class="minimal-select" name="contrato">
                            <option value="1" <?php echo (($libro['contrato'] ?? '1') === '1') ? 'selected' : ''; ?>>1 - Activo</option>
                            <option value="0" <?php echo (($libro['contrato'] ?? '1') === '0') ? 'selected' : ''; ?>>0 - Pendiente</option>
                        </select>
                    </div>

                    <!-- Ventas Totales con nota explicativa -->
                    <div class="col-md-3 minimal-form-group">
                        <label class="minimal-label">Ventas Totales (Acumuladas)</label>
                        <input type="number" min="0" class="minimal-input" name="total_ventas" 
                               value="<?php echo htmlspecialchars($libro['total_ventas'] ?? '0'); ?>">
                        <small class="text-muted" style="font-size: 0.72rem;">Se suma automáticamente al registrar ventas.</small>
                    </div>

                    <div class="col-md-4 minimal-form-group">
                        <label class="minimal-label">Fecha de Publicación</label>
                        <input type="date" class="minimal-input" name="fecha_pub" 
                               value="<?php echo htmlspecialchars(!empty($libro['fecha_pub']) ? date('Y-m-d', strtotime($libro['fecha_pub'])) : date('Y-m-d')); ?>">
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
