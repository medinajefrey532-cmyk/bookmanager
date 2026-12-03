<?php
/**
 * ============================================================================
 * VISTA: Registrar Nuevo Libro (views/titulos/crear.php)
 * ============================================================================
 * Muestra el formulario para dar de alta una obra en el catálogo.
 * Valida los datos en el servidor e incluye el <select> dinámico de editoriales.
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

// Esta línea obtiene el listado de editoriales desde la tabla publicadores para el selector
$publicadores = $tituloModel->getPublicadores();

// Esta línea inicializa el arreglo de posibles errores de validación
$errores = [];

// Este arreglo almacena los valores por defecto del formulario
$valores = [
    'id_titulo'    => '',
    'titulo'       => '',
    'tipo'         => 'business',
    'id_pub'       => '',
    'precio'       => '0.00',
    'avance'       => '0.00',
    'contrato'     => '1',
    'total_ventas' => '0',
    'fecha_pub'    => date('Y-m-d'),
    'notas'        => ''
];

// Esta condición comprueba si el usuario envió el formulario mediante método POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Estas líneas capturan y limpian cada campo enviado por el usuario
    $valores['id_titulo']    = trim($_POST['id_titulo'] ?? '');
    $valores['titulo']       = trim($_POST['titulo'] ?? '');
    $valores['tipo']         = trim($_POST['tipo'] ?? 'business');
    $valores['id_pub']       = trim($_POST['id_pub'] ?? '');
    $valores['precio']       = trim($_POST['precio'] ?? '0');
    $valores['avance']       = trim($_POST['avance'] ?? '0');
    $valores['contrato']     = trim($_POST['contrato'] ?? '1');
    $valores['total_ventas'] = trim($_POST['total_ventas'] ?? '0');
    $valores['fecha_pub']    = trim($_POST['fecha_pub'] ?? date('Y-m-d'));
    $valores['notas']        = trim($_POST['notas'] ?? '');

    // Esta validación comprueba que el código no esté vacío
    if (empty($valores['id_titulo'])) {
        $errores[] = "El código del libro es obligatorio.";
    // Esta validación comprueba que el código no exista ya en la base de datos
    } elseif ($tituloModel->exists($valores['id_titulo'])) {
        $errores[] = "Ya existe un libro con el código '{$valores['id_titulo']}'.";
    }

    // Esta validación comprueba que el título de la obra no esté vacío
    if (empty($valores['titulo'])) {
        $errores[] = "El título de la obra es obligatorio.";
    }

    // Esta validación comprueba que se haya seleccionado una editorial del <select>
    if (empty($valores['id_pub'])) {
        $errores[] = "Debes seleccionar una editorial (publicador) de la lista.";
    }

    // Esta validación cumple el requisito obligatorio: el precio no puede ser negativo
    if (!is_numeric($valores['precio']) || (float)$valores['precio'] < 0) {
        $errores[] = "El precio del libro no puede ser negativo.";
    }

    // Esta condición procede a guardar solo si no ocurrió ningún error
    if (empty($errores)) {
        // Esta línea llama al método create() del modelo para insertar en MySQL con PDO
        if ($tituloModel->create($valores)) {
            // Esta línea redirige al listado mostrando la notificación de éxito
            header("Location: index.php?msg=creado");
            exit;
        } else {
            $errores[] = "Ocurrió un error al intentar guardar el libro en la base de datos.";
        }
    }
}

// Variables de encabezado
$page_title = "Nuevo Libro - BookManager";
$active_page = "titulos";
$base_url = "../../";

// Esta línea incluye el encabezado visual
require_once __DIR__ . '/../../includes/header.php';
?>

<div style="max-width: 800px; margin: 0 auto;">
    <!-- Encabezado de la página de creación -->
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

    <!-- Este bloque muestra la lista de errores si alguna validación falló -->
    <?php if (!empty($errores)): ?>
        <div class="alert alert-danger border-0 shadow-sm mb-4" role="alert">
            <ul class="mb-0 ps-3 small">
                <?php foreach ($errores as $err): ?>
                    <li><?php echo htmlspecialchars($err); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Tarjeta del formulario minimalista -->
    <div class="surface-card">
        <div class="p-4">
            <form action="crear.php" method="POST" autocomplete="off">
                <div class="row g-3">
                    <!-- Campo: Código ID -->
                    <div class="col-md-4 minimal-form-group">
                        <label class="minimal-label">Código ID <span class="text-danger">*</span></label>
                        <input type="text" class="minimal-input" name="id_titulo" placeholder="Ej: LIB007" maxlength="10" 
                               value="<?php echo htmlspecialchars($valores['id_titulo']); ?>" required>
                    </div>

                    <!-- Campo: Título del libro -->
                    <div class="col-md-8 minimal-form-group">
                        <label class="minimal-label">Título de la Obra <span class="text-danger">*</span></label>
                        <input type="text" class="minimal-input" name="titulo" placeholder="Ej: Don Quijote de la Mancha" maxlength="150" 
                               value="<?php echo htmlspecialchars($valores['titulo']); ?>" required>
                    </div>

                    <!-- Campo: Género o Tipo -->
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

                    <!-- Selector dinámico de editoriales cargado desde la base de datos -->
                    <div class="col-md-6 minimal-form-group">
                        <label class="minimal-label">Editorial (Publicador) <span class="text-danger">*</span></label>
                        <select class="minimal-select" name="id_pub" required>
                            <option value="">-- Seleccionar Editorial --</option>
                            <!-- Este ciclo recorre las editoriales traídas desde la base de datos por el modelo -->
                            <?php foreach ($publicadores as $pub): ?>
                                <option value="<?php echo htmlspecialchars($pub['id_pub']); ?>" 
                                        <?php echo ($valores['id_pub'] === $pub['id_pub']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($pub['nombre_pub']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Campo: Precio -->
                    <div class="col-md-3 minimal-form-group">
                        <label class="minimal-label">Precio ($) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" class="minimal-input" name="precio" 
                               value="<?php echo htmlspecialchars($valores['precio']); ?>" required>
                    </div>

                    <!-- Campo: Avance -->
                    <div class="col-md-3 minimal-form-group">
                        <label class="minimal-label">Avance ($)</label>
                        <input type="number" step="0.01" min="0" class="minimal-input" name="avance" 
                               value="<?php echo htmlspecialchars($valores['avance']); ?>">
                    </div>

                    <!-- Campo: Contrato -->
                    <div class="col-md-3 minimal-form-group">
                        <label class="minimal-label">Contrato</label>
                        <select class="minimal-select" name="contrato">
                            <option value="1" <?php echo ($valores['contrato'] === '1') ? 'selected' : ''; ?>>1 - Activo</option>
                            <option value="0" <?php echo ($valores['contrato'] === '0') ? 'selected' : ''; ?>>0 - Pendiente</option>
                        </select>
                    </div>

                    <!-- Campo: Total de Ventas -->
                    <div class="col-md-3 minimal-form-group">
                        <label class="minimal-label">Ventas Totales</label>
                        <input type="number" min="0" class="minimal-input" name="total_ventas" 
                               value="<?php echo htmlspecialchars($valores['total_ventas']); ?>">
                    </div>

                    <!-- Campo: Fecha de Publicación -->
                    <div class="col-md-4 minimal-form-group">
                        <label class="minimal-label">Fecha de Publicación</label>
                        <input type="date" class="minimal-input" name="fecha_pub" 
                               value="<?php echo htmlspecialchars($valores['fecha_pub']); ?>">
                    </div>

                    <!-- Campo: Notas -->
                    <div class="col-md-8 minimal-form-group">
                        <label class="minimal-label">Notas o Sinopsis</label>
                        <textarea class="minimal-textarea" name="notas" rows="1" placeholder="Descripción breve..."><?php echo htmlspecialchars($valores['notas']); ?></textarea>
                    </div>
                </div>

                <!-- Botones de acción del formulario -->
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

<!-- Cierre de página -->
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
