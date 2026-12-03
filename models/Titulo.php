<?php
/**
 * ============================================================================
 * MODELO: Titulo.php (Entidad Libro)
 * ============================================================================
 * @author Jefrey Encarnación - Matrícula: 100687695
 * Gestiona las operaciones CRUD y estadísticas sobre la tabla 'titulos':
 * (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato).
 */

class Titulo {
    // Estas propiedades almacenan la conexión PDO y el nombre de la tabla en MySQL
    private ?PDO $db = null;
    private string $table = "titulos";

    // Estas propiedades privadas encapsulan las columnas de la entidad Titulo
    private ?string $id_titulo = null;
    private ?string $titulo = null;
    private ?string $tipo = null;
    private ?string $id_pub = null;
    private ?float $precio = null;
    private ?float $avance = null;
    private ?int $total_ventas = null;
    private ?string $notas = null;
    private ?string $fecha_pub = null;
    private ?string $contrato = null;

    /**
     * Este constructor recibe la conexión PDO activa
     */
    public function __construct(PDO $db) {
        $this->db = $db;
    }

    // Estos métodos getters y setters encapsulan el acceso a las propiedades privadas
    public function getIdTitulo(): ?string { return $this->id_titulo; }
    public function setIdTitulo(?string $id): void { $this->id_titulo = trim((string)$id); }
    public function getTitulo(): ?string { return $this->titulo; }
    public function setTitulo(?string $t): void { $this->titulo = trim((string)$t); }
    public function getTipo(): ?string { return $this->tipo; }
    public function setTipo(?string $tipo): void { $this->tipo = trim((string)$tipo); }
    public function getIdPub(): ?string { return $this->id_pub; }
    public function setIdPub(?string $pub): void { $this->id_pub = trim((string)$pub); }
    public function getPrecio(): ?float { return $this->precio; }
    public function setPrecio(?float $p): void { $this->precio = $p !== null ? (float)$p : 0.0; }
    public function getTotalVentas(): ?int { return $this->total_ventas; }
    public function setTotalVentas(?int $v): void { $this->total_ventas = $v !== null ? (int)$v : 0; }
    public function getContrato(): ?string { return $this->contrato; }
    public function setContrato(?string $c): void { $this->contrato = trim((string)$c); }

    /**
     * Este método obtiene todos los libros junto con el nombre de su editorial
     */
    public function getAll(): array {
        // Esta consulta une titulos con publicadores unificando el cotejamiento
        $sql = "SELECT t.id_titulo, t.titulo, t.tipo, t.id_pub, 
                       COALESCE(t.precio, 0) AS precio, 
                       COALESCE(t.avance, 0) AS avance, 
                       COALESCE(t.total_ventas, 0) AS total_ventas,
                       t.fecha_pub, t.notas, t.contrato,
                       COALESCE(p.nombre_pub, 'Sin Editorial') AS editorial
                FROM {$this->table} t
                LEFT JOIN publicadores p ON t.id_pub COLLATE utf8mb4_unicode_ci = p.id_pub COLLATE utf8mb4_unicode_ci
                ORDER BY t.titulo ASC";

        // Esta línea prepara y ejecuta la consulta de lectura
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        // Esta línea devuelve la lista completa de libros
        return $stmt->fetchAll() ?: [];
    }

    /**
     * Este método busca un libro específico por su código
     */
    public function getById(string $id): ?array {
        // Esta consulta selecciona el libro y su editorial filtrando por id_titulo
        $sql = "SELECT t.id_titulo, t.titulo, t.tipo, t.id_pub, 
                       COALESCE(t.precio, 0) AS precio, 
                       COALESCE(t.avance, 0) AS avance, 
                       COALESCE(t.total_ventas, 0) AS total_ventas,
                       t.fecha_pub, t.notas, t.contrato,
                       COALESCE(p.nombre_pub, 'Sin Editorial') AS editorial
                FROM {$this->table} t
                LEFT JOIN publicadores p ON t.id_pub COLLATE utf8mb4_unicode_ci = p.id_pub COLLATE utf8mb4_unicode_ci
                WHERE t.id_titulo COLLATE utf8mb4_unicode_ci = :id COLLATE utf8mb4_unicode_ci
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        $stmt->execute();
        $res = $stmt->fetch();
        return $res ?: null;
    }

    /**
     * Este método obtiene los autores asociados a un libro mediante la tabla intermedia titulo_autor
     */
    public function getAutoresByTitulo(string $id): array {
        // Esta consulta une titulo_autor con autores y los ordena por orden de autoría
        $sql = "SELECT a.id_autor, a.nombre, a.apellido, ta.ord_au, ta.derechos
                FROM titulo_autor ta
                INNER JOIN autores a ON ta.id_autor COLLATE utf8mb4_unicode_ci = a.id_autor COLLATE utf8mb4_unicode_ci
                WHERE ta.id_titulo COLLATE utf8mb4_unicode_ci = :id COLLATE utf8mb4_unicode_ci
                ORDER BY ta.ord_au ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll() ?: [];
    }

    /**
     * Este método obtiene el catálogo de editoriales para rellenar selectores en formularios
     */
    public function getPublicadores(): array {
        $sql = "SELECT id_pub, nombre_pub, ciudad, estado FROM publicadores ORDER BY nombre_pub ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll() ?: [];
    }

    /**
     * Este método verifica si ya existe un libro con el código especificado
     */
    public function exists(string $id): bool {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE id_titulo = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        $stmt->execute();
        return (int)$stmt->fetchColumn() > 0;
    }

    /**
     * Este método inserta un nuevo libro en la tabla titulos
     */
    public function create(array $datos): bool {
        // Esta sentencia INSERT define todos los campos requeridos por el esquema oficial
        $sql = "INSERT INTO {$this->table} 
                (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato) 
                VALUES 
                (:id_titulo, :titulo, :tipo, :id_pub, :precio, :avance, :total_ventas, :notas, :fecha_pub, :contrato)";

        $stmt = $this->db->prepare($sql);

        // Estas líneas formatean y limitan cada valor según la definición de cada columna
        $id       = substr(trim($datos['id_titulo'] ?? ''), 0, 6);
        $titulo   = substr(trim($datos['titulo'] ?? ''), 0, 60);
        $tipo     = substr(trim($datos['tipo'] ?? 'business'), 0, 15);
        $id_pub   = substr(trim($datos['id_pub'] ?? ''), 0, 4);
        $precio   = (float)($datos['precio'] ?? 0.0);
        $avance   = (float)($datos['avance'] ?? 0.0);
        $ventas   = (int)($datos['total_ventas'] ?? 0);
        $fecha    = !empty($datos['fecha_pub']) ? date('Y-m-d H:i:s', strtotime($datos['fecha_pub'])) : date('Y-m-d H:i:s');
        $notas    = substr(trim($datos['notas'] ?? ''), 0, 255);
        $contrato = substr(trim($datos['contrato'] ?? '1'), 0, 1);

        // Estas líneas vinculan los valores saneados a los parámetros preparados
        $stmt->bindParam(':id_titulo', $id, PDO::PARAM_STR);
        $stmt->bindParam(':titulo', $titulo, PDO::PARAM_STR);
        $stmt->bindParam(':tipo', $tipo, PDO::PARAM_STR);
        $stmt->bindParam(':id_pub', $id_pub, PDO::PARAM_STR);
        $stmt->bindParam(':precio', $precio);
        $stmt->bindParam(':avance', $avance);
        $stmt->bindParam(':total_ventas', $ventas, PDO::PARAM_INT);
        $stmt->bindParam(':notas', $notas, PDO::PARAM_STR);
        $stmt->bindParam(':fecha_pub', $fecha, PDO::PARAM_STR);
        $stmt->bindParam(':contrato', $contrato, PDO::PARAM_STR);

        // Esta línea ejecuta la inserción en MySQL
        return $stmt->execute();
    }

    /**
     * Este método actualiza los datos de un libro existente en la base de datos
     */
    public function update(string $id, array $datos): bool {
        // Esta sentencia UPDATE modifica los campos del libro correspondiente al id_titulo
        $sql = "UPDATE {$this->table} 
                SET titulo = :titulo, 
                    tipo = :tipo, 
                    id_pub = :id_pub, 
                    precio = :precio, 
                    avance = :avance, 
                    total_ventas = :total_ventas, 
                    fecha_pub = :fecha_pub, 
                    notas = :notas,
                    contrato = :contrato
                WHERE id_titulo = :id";

        $stmt = $this->db->prepare($sql);

        // Estas líneas limpian y ajustan los nuevos datos recibidos
        $titulo   = substr(trim($datos['titulo'] ?? ''), 0, 60);
        $tipo     = substr(trim($datos['tipo'] ?? 'business'), 0, 15);
        $id_pub   = substr(trim($datos['id_pub'] ?? ''), 0, 4);
        $precio   = (float)($datos['precio'] ?? 0.0);
        $avance   = (float)($datos['avance'] ?? 0.0);
        $ventas   = (int)($datos['total_ventas'] ?? 0);
        $fecha    = !empty($datos['fecha_pub']) ? date('Y-m-d H:i:s', strtotime($datos['fecha_pub'])) : date('Y-m-d H:i:s');
        $notas    = substr(trim($datos['notas'] ?? ''), 0, 255);
        $contrato = substr(trim($datos['contrato'] ?? '1'), 0, 1);

        // Estas líneas enlazan cada parámetro SQL
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        $stmt->bindParam(':titulo', $titulo, PDO::PARAM_STR);
        $stmt->bindParam(':tipo', $tipo, PDO::PARAM_STR);
        $stmt->bindParam(':id_pub', $id_pub, PDO::PARAM_STR);
        $stmt->bindParam(':precio', $precio);
        $stmt->bindParam(':avance', $avance);
        $stmt->bindParam(':total_ventas', $ventas, PDO::PARAM_INT);
        $stmt->bindParam(':fecha_pub', $fecha, PDO::PARAM_STR);
        $stmt->bindParam(':notas', $notas, PDO::PARAM_STR);
        $stmt->bindParam(':contrato', $contrato, PDO::PARAM_STR);

        return $stmt->execute();
    }

    /**
     * Este método elimina un libro y sus registros relacionados en otras tablas
     */
    public function delete(string $id): bool {
        // Estas líneas eliminan las dependencias del libro antes de borrarlo
        $this->db->prepare("DELETE FROM detalle_venta WHERE id_titulo = :id")->execute([':id' => $id]);
        $this->db->prepare("DELETE FROM titulo_autor WHERE id_titulo = :id")->execute([':id' => $id]);
        $this->db->prepare("DELETE FROM derechos WHERE id_titulo = :id")->execute([':id' => $id]);

        // Esta sentencia elimina el registro principal de la tabla titulos
        $sql = "DELETE FROM {$this->table} WHERE id_titulo = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        return $stmt->execute();
    }

    /**
     * Este método retorna la cantidad total de libros en el catálogo
     */
    public function count(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM {$this->table}")->fetchColumn();
    }

    /**
     * Este método calcula el precio promedio de los libros con precio asignado
     */
    public function avgPrecio(): float {
        return (float)$this->db->query("SELECT COALESCE(AVG(precio), 0) FROM {$this->table} WHERE precio IS NOT NULL")->fetchColumn();
    }

    /**
     * Este método suma el total de copias vendidas acumuladas en el catálogo
     */
    public function totalVentas(): int {
        return (int)$this->db->query("SELECT COALESCE(SUM(total_ventas), 0) FROM {$this->table}")->fetchColumn();
    }

    /**
     * Este método calcula la facturación estimada multiplicando precio por ventas de cada libro
     */
    public function totalIngresos(): float {
        return (float)$this->db->query("SELECT COALESCE(SUM(COALESCE(precio, 0) * COALESCE(total_ventas, 0)), 0) FROM {$this->table}")->fetchColumn();
    }
}
