<?php
/**
 * ============================================================================
 * MODELO: Titulo.php (Entidad Libro)
 * ============================================================================
 * Esta clase representa la tabla 'titulos' en la base de datos MySQL.
 * Aplica Programación Orientada a Objetos (POO) con encapsulamiento estricto
 * y sentencias preparadas mediante PDO para máxima seguridad.
 */

class Titulo {
    // Esta línea define la propiedad privada para la conexión PDO
    private ?PDO $db = null;

    // Esta línea define el nombre exacto de la tabla en MySQL
    private string $table = "titulos";

    // Estas líneas definen las propiedades privadas que representan cada columna de la tabla
    private ?string $id_titulo = null;       // Código único del libro (ej. LIB001)
    private ?string $titulo = null;          // Nombre o título de la obra
    private ?string $tipo = null;            // Género o categoría (Novela, Tecnología, etc.)
    private ?string $id_pub = null;          // Clave foránea que apunta a la editorial en 'publicadores'
    private ?float $precio = null;           // Precio de venta al público en dólares/pesos
    private ?float $avance = null;           // Monto de anticipo o avance otorgado al autor
    private ?int $regalias = null;           // Porcentaje de regalías que recibe el autor
    private ?int $ventas_anuales = null;     // Cantidad de copias vendidas en el año
    private ?string $fecha_pub = null;       // Fecha oficial de lanzamiento del libro
    private ?string $notas = null;           // Sinopsis o comentarios sobre la obra

    /**
     * Esta función constructora recibe la conexión PDO y la guarda en la clase
     */
    public function __construct(PDO $db) {
        // Esta línea asigna la conexión recibida a la propiedad privada $db
        $this->db = $db;
    }

    // ========================================================================
    // GETTERS Y SETTERS (Encapsulamiento de datos)
    // ========================================================================

    // Esta función devuelve el ID del título
    public function getIdTitulo(): ?string { return $this->id_titulo; }

    // Esta función asigna y limpia el ID del título
    public function setIdTitulo(?string $id): void { $this->id_titulo = trim((string)$id); }

    // Esta función devuelve el nombre del libro
    public function getTitulo(): ?string { return $this->titulo; }

    // Esta función asigna y limpia el nombre del libro
    public function setTitulo(?string $t): void { $this->titulo = trim((string)$t); }

    // Esta función devuelve la categoría o tipo
    public function getTipo(): ?string { return $this->tipo; }

    // Esta función asigna el tipo
    public function setTipo(?string $tipo): void { $this->tipo = trim((string)$tipo); }

    // Esta función devuelve el ID de la editorial
    public function getIdPub(): ?string { return $this->id_pub; }

    // Esta función asigna el ID de la editorial
    public function setIdPub(?string $pub): void { $this->id_pub = trim((string)$pub); }

    // Esta función devuelve el precio
    public function getPrecio(): ?float { return $this->precio; }

    // Esta función asigna el precio asegurando que sea un número flotante
    public function setPrecio(?float $p): void { $this->precio = $p !== null ? (float)$p : 0.0; }

    // Esta función devuelve las ventas anuales
    public function getVentasAnuales(): ?int { return $this->ventas_anuales; }

    // Esta función asigna las ventas asegurando que sea un número entero
    public function setVentasAnuales(?int $v): void { $this->ventas_anuales = $v !== null ? (int)$v : 0; }

    // ========================================================================
    // MÉTODOS CRUD (Operaciones con la Base de Datos)
    // ========================================================================

    /**
     * Esta función consulta y retorna todos los libros de la base de datos
     * Realiza un INNER/LEFT JOIN con la tabla 'publicadores' para traer el nombre de la editorial
     */
    public function getAll(): array {
        // Esta línea escribe la consulta SQL con JOIN para traer el nombre de la editorial
        $sql = "SELECT t.id_titulo, t.titulo, t.tipo, t.id_pub, t.precio, 
                       t.avance, t.regalias, t.ventas_anuales, t.fecha_pub, t.notas,
                       COALESCE(p.nombre_pub, 'Sin Editorial') AS editorial
                FROM {$this->table} t
                LEFT JOIN publicadores p ON t.id_pub = p.id_pub
                ORDER BY t.titulo ASC";

        // Esta línea prepara la sentencia para evitar inyección SQL
        $stmt = $this->db->prepare($sql);

        // Esta línea ejecuta la consulta en el motor MySQL
        $stmt->execute();

        // Esta línea extrae y retorna todos los registros como un arreglo asociativo
        return $stmt->fetchAll();
    }

    /**
     * Esta función busca y devuelve un solo libro según su ID
     */
    public function getById(string $id): ?array {
        // Esta línea define la consulta con un marcador de posición seguro (:id)
        $sql = "SELECT t.id_titulo, t.titulo, t.tipo, t.id_pub, t.precio, 
                       t.avance, t.regalias, t.ventas_anuales, t.fecha_pub, t.notas,
                       p.nombre_pub AS editorial
                FROM {$this->table} t
                LEFT JOIN publicadores p ON t.id_pub = p.id_pub
                WHERE t.id_titulo = :id 
                LIMIT 1";

        // Esta línea prepara la consulta
        $stmt = $this->db->prepare($sql);

        // Esta línea vincula de forma segura el parámetro $id con el marcador :id
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);

        // Esta línea ejecuta la consulta en la base de datos
        $stmt->execute();

        // Esta línea obtiene la fila encontrada
        $res = $stmt->fetch();

        // Esta línea retorna los datos encontrados o null si no existe
        return $res ?: null;
    }

    /**
     * Esta función consulta la tabla 'publicadores' para llenar el <select> en el formulario
     * Cumple el reto específico solicitado en la rúbrica de la Semana 2
     */
    public function getPublicadores(): array {
        // Esta línea selecciona el código y nombre de todas las editoriales
        $sql = "SELECT id_pub, nombre_pub, pais FROM publicadores ORDER BY nombre_pub ASC";

        // Esta línea prepara la sentencia
        $stmt = $this->db->prepare($sql);

        // Esta línea ejecuta la lectura de editoriales
        $stmt->execute();

        // Esta línea retorna el listado de editoriales para el <select>
        return $stmt->fetchAll();
    }

    /**
     * Esta función verifica si un código de libro ya existe para evitar duplicados
     */
    public function exists(string $id): bool {
        // Esta línea cuenta cuántos libros tienen ese mismo ID
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE id_titulo = :id";

        // Esta línea prepara la consulta
        $stmt = $this->db->prepare($sql);

        // Esta línea asocia el parámetro de forma segura
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);

        // Esta línea ejecuta la verificación
        $stmt->execute();

        // Esta línea retorna true si el conteo es mayor a cero
        return (int)$stmt->fetchColumn() > 0;
    }

    /**
     * Esta función inserta un nuevo libro en la base de datos
     */
    public function create(array $datos): bool {
        // Esta línea define la sentencia INSERT con marcadores nombrados
        $sql = "INSERT INTO {$this->table} 
                (id_titulo, titulo, tipo, id_pub, precio, avance, regalias, ventas_anuales, fecha_pub, notas) 
                VALUES 
                (:id_titulo, :titulo, :tipo, :id_pub, :precio, :avance, :regalias, :ventas_anuales, :fecha_pub, :notas)";

        // Esta línea prepara la sentencia INSERT
        $stmt = $this->db->prepare($sql);

        // Estas líneas limpian y normalizan los datos recibidos del formulario
        $id = trim($datos['id_titulo'] ?? '');
        $titulo = trim($datos['titulo'] ?? '');
        $tipo = trim($datos['tipo'] ?? 'General');
        $id_pub = trim($datos['id_pub'] ?? '');
        $precio = (float)($datos['precio'] ?? 0.0);
        $avance = (float)($datos['avance'] ?? 0.0);
        $regalias = (int)($datos['regalias'] ?? 0);
        $ventas = (int)($datos['ventas_anuales'] ?? 0);
        $fecha = !empty($datos['fecha_pub']) ? $datos['fecha_pub'] : date('Y-m-d');
        $notas = !empty($datos['notas']) ? trim($datos['notas']) : null;

        // Estas líneas vinculan cada variable con su respectivo marcador en el SQL
        $stmt->bindParam(':id_titulo', $id, PDO::PARAM_STR);
        $stmt->bindParam(':titulo', $titulo, PDO::PARAM_STR);
        $stmt->bindParam(':tipo', $tipo, PDO::PARAM_STR);
        $stmt->bindParam(':id_pub', $id_pub, PDO::PARAM_STR);
        $stmt->bindParam(':precio', $precio);
        $stmt->bindParam(':avance', $avance);
        $stmt->bindParam(':regalias', $regalias, PDO::PARAM_INT);
        $stmt->bindParam(':ventas_anuales', $ventas, PDO::PARAM_INT);
        $stmt->bindParam(':fecha_pub', $fecha, PDO::PARAM_STR);
        $stmt->bindParam(':notas', $notas, PDO::PARAM_STR);

        // Esta línea ejecuta la inserción y retorna true si tuvo éxito
        return $stmt->execute();
    }

    /**
     * Esta función actualiza los datos de un libro existente
     */
    public function update(string $id, array $datos): bool {
        // Esta línea define la sentencia UPDATE con marcadores nombrados
        $sql = "UPDATE {$this->table} 
                SET titulo = :titulo, 
                    tipo = :tipo, 
                    id_pub = :id_pub, 
                    precio = :precio, 
                    avance = :avance, 
                    regalias = :regalias, 
                    ventas_anuales = :ventas_anuales, 
                    fecha_pub = :fecha_pub, 
                    notas = :notas 
                WHERE id_titulo = :id";

        // Esta línea prepara la sentencia
        $stmt = $this->db->prepare($sql);

        // Estas líneas capturan los nuevos valores
        $titulo = trim($datos['titulo'] ?? '');
        $tipo = trim($datos['tipo'] ?? 'General');
        $id_pub = trim($datos['id_pub'] ?? '');
        $precio = (float)($datos['precio'] ?? 0.0);
        $avance = (float)($datos['avance'] ?? 0.0);
        $regalias = (int)($datos['regalias'] ?? 0);
        $ventas = (int)($datos['ventas_anuales'] ?? 0);
        $fecha = !empty($datos['fecha_pub']) ? $datos['fecha_pub'] : date('Y-m-d');
        $notas = !empty($datos['notas']) ? trim($datos['notas']) : null;

        // Estas líneas vinculan los nuevos valores a la consulta
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        $stmt->bindParam(':titulo', $titulo, PDO::PARAM_STR);
        $stmt->bindParam(':tipo', $tipo, PDO::PARAM_STR);
        $stmt->bindParam(':id_pub', $id_pub, PDO::PARAM_STR);
        $stmt->bindParam(':precio', $precio);
        $stmt->bindParam(':avance', $avance);
        $stmt->bindParam(':regalias', $regalias, PDO::PARAM_INT);
        $stmt->bindParam(':ventas_anuales', $ventas, PDO::PARAM_INT);
        $stmt->bindParam(':fecha_pub', $fecha, PDO::PARAM_STR);
        $stmt->bindParam(':notas', $notas, PDO::PARAM_STR);

        // Esta línea ejecuta la actualización y retorna true si se guardó
        return $stmt->execute();
    }

    /**
     * Esta función elimina un libro por su ID
     */
    public function delete(string $id): bool {
        // Esta línea define la sentencia DELETE
        $sql = "DELETE FROM {$this->table} WHERE id_titulo = :id";

        // Esta línea prepara la sentencia
        $stmt = $this->db->prepare($sql);

        // Esta línea vincula el ID a eliminar
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);

        // Esta línea ejecuta el borrado en la base de datos
        return $stmt->execute();
    }

    // ========================================================================
    // MÉTODOS DE ANÁLISIS Y ESTADÍSTICAS (Para el Dashboard)
    // ========================================================================

    /**
     * Esta función cuenta cuántos libros existen en total en el catálogo
     */
    public function count(): int {
        // Esta línea consulta la cantidad total de filas
        $sql = "SELECT COUNT(*) FROM {$this->table}";
        // Esta línea prepara y ejecuta
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        // Esta línea retorna el número entero
        return (int)$stmt->fetchColumn();
    }

    /**
     * Esta función calcula el precio promedio de todos los libros
     */
    public function avgPrecio(): float {
        // Esta línea calcula la media de los precios
        $sql = "SELECT AVG(precio) FROM {$this->table}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        // Esta línea retorna el promedio como decimal
        return (float)$stmt->fetchColumn();
    }

    /**
     * Esta función suma todas las ventas anuales acumuladas (unidades vendidas)
     * ¿De dónde sale? De sumar la columna 'ventas_anuales' de cada libro registrado
     */
    public function totalVentas(): int {
        // Esta línea suma la columna 'ventas_anuales' de todos los libros
        $sql = "SELECT SUM(ventas_anuales) FROM {$this->table}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        // Esta línea retorna la suma total de copias vendidas
        return (int)$stmt->fetchColumn();
    }

    /**
     * Esta función calcula los ingresos monetarios brutos estimados
     * Multiplica el precio de cada libro por sus unidades vendidas y suma el total
     */
    public function totalIngresos(): float {
        // Esta línea multiplica el precio por las ventas de cada fila y las suma
        $sql = "SELECT SUM(precio * ventas_anuales) FROM {$this->table}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        // Esta línea retorna el dinero total generado
        return (float)$stmt->fetchColumn();
    }
}
