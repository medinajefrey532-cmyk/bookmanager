<?php
/**
 * Modelo Titulo (Libro)
 * Representa la entidad Libro/Título y maneja todas las operaciones CRUD.
 * Incluye la relación con la tabla 'publicadores' y sentencias preparadas con PDO.
 */
class Titulo {
    private ?PDO $db = null;
    private string $table = "titulos";

    // Propiedades de la entidad
    private ?string $id_titulo = null;
    private ?string $titulo = null;
    private ?string $tipo = null;
    private ?string $id_pub = null;
    private ?float $precio = null;
    private ?float $avance = null;
    private ?int $regalias = null;
    private ?int $ventas_anuales = null;
    private ?string $fecha_pub = null;
    private ?string $notas = null;

    /**
     * Constructor con inyección de dependencia PDO
     * @param PDO $db
     */
    public function __construct(PDO $db) {
        $this->db = $db;
    }

    // Getters y Setters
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

    public function getAvance(): ?float { return $this->avance; }
    public function setAvance(?float $a): void { $this->avance = $a !== null ? (float)$a : 0.0; }

    public function getRegalias(): ?int { return $this->regalias; }
    public function setRegalias(?int $r): void { $this->regalias = $r !== null ? (int)$r : 0; }

    public function getVentasAnuales(): ?int { return $this->ventas_anuales; }
    public function setVentasAnuales(?int $v): void { $this->ventas_anuales = $v !== null ? (int)$v : 0; }

    public function getFechaPub(): ?string { return $this->fecha_pub; }
    public function setFechaPub(?string $f): void { $this->fecha_pub = $f ? trim((string)$f) : null; }

    public function getNotas(): ?string { return $this->notas; }
    public function setNotas(?string $n): void { $this->notas = $n ? trim((string)$n) : null; }

    /**
     * Obtiene todos los libros junto al nombre de su Editorial (JOIN con publicadores)
     * @return array
     */
    public function getAll(): array {
        $sql = "SELECT t.id_titulo, t.titulo, t.tipo, t.id_pub, t.precio, 
                       t.avance, t.regalias, t.ventas_anuales, t.fecha_pub, t.notas,
                       COALESCE(p.nombre_pub, 'Sin Editorial') AS editorial
                FROM {$this->table} t
                LEFT JOIN publicadores p ON t.id_pub = p.id_pub
                ORDER BY t.titulo ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Obtiene un libro específico por su ID
     * @param string $id
     * @return array|null
     */
    public function getById(string $id): ?array {
        $sql = "SELECT t.id_titulo, t.titulo, t.tipo, t.id_pub, t.precio, 
                       t.avance, t.regalias, t.ventas_anuales, t.fecha_pub, t.notas,
                       p.nombre_pub AS editorial
                FROM {$this->table} t
                LEFT JOIN publicadores p ON t.id_pub = p.id_pub
                WHERE t.id_titulo = :id 
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        $stmt->execute();
        $res = $stmt->fetch();
        return $res ?: null;
    }

    /**
     * Requisito Semana 2: Método en el modelo para cargar la lista de editoriales
     * para rellenar el elemento <select> de los formularios.
     * @return array
     */
    public function getPublicadores(): array {
        $sql = "SELECT id_pub, nombre_pub, pais FROM publicadores ORDER BY nombre_pub ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Verifica si un ID de título ya existe
     * @param string $id
     * @return bool
     */
    public function exists(string $id): bool {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE id_titulo = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        $stmt->execute();
        return (int)$stmt->fetchColumn() > 0;
    }

    /**
     * Inserta un nuevo título/libro en la base de datos
     * @param array $datos
     * @return bool
     */
    public function create(array $datos): bool {
        $sql = "INSERT INTO {$this->table} 
                (id_titulo, titulo, tipo, id_pub, precio, avance, regalias, ventas_anuales, fecha_pub, notas) 
                VALUES 
                (:id_titulo, :titulo, :tipo, :id_pub, :precio, :avance, :regalias, :ventas_anuales, :fecha_pub, :notas)";

        $stmt = $this->db->prepare($sql);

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

        return $stmt->execute();
    }

    /**
     * Actualiza un título/libro existente
     * @param string $id
     * @param array $datos
     * @return bool
     */
    public function update(string $id, array $datos): bool {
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

        $stmt = $this->db->prepare($sql);

        $titulo = trim($datos['titulo'] ?? '');
        $tipo = trim($datos['tipo'] ?? 'General');
        $id_pub = trim($datos['id_pub'] ?? '');
        $precio = (float)($datos['precio'] ?? 0.0);
        $avance = (float)($datos['avance'] ?? 0.0);
        $regalias = (int)($datos['regalias'] ?? 0);
        $ventas = (int)($datos['ventas_anuales'] ?? 0);
        $fecha = !empty($datos['fecha_pub']) ? $datos['fecha_pub'] : date('Y-m-d');
        $notas = !empty($datos['notas']) ? trim($datos['notas']) : null;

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

        return $stmt->execute();
    }

    /**
     * Elimina un libro por su ID
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool {
        $sql = "DELETE FROM {$this->table} WHERE id_titulo = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        return $stmt->execute();
    }

    /**
     * Retorna el total de libros en catálogo
     * @return int
     */
    public function count(): int {
        $sql = "SELECT COUNT(*) FROM {$this->table}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    /**
     * Retorna el precio promedio de los libros
     * @return float
     */
    public function avgPrecio(): float {
        $sql = "SELECT AVG(precio) FROM {$this->table}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return (float)$stmt->fetchColumn();
    }

    /**
     * Retorna las ventas anuales totales acumuladas
     * @return int
     */
    public function totalVentas(): int {
        $sql = "SELECT SUM(ventas_anuales) FROM {$this->table}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }
}
