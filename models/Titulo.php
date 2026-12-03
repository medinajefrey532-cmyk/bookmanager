<?php
/**
 * ============================================================================
 * MODELO: Titulo.php (Entidad Libro)
 * ============================================================================
 * Gestiona la tabla 'titulos' del esquema oficial:
 * (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato)
 */

class Titulo {
    private ?PDO $db = null;
    private string $table = "titulos";

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Obtiene todos los libros con su editorial asociada
     */
    public function getAll(): array {
        $sql = "SELECT t.id_titulo, t.titulo, t.tipo, t.id_pub, 
                       COALESCE(t.precio, 0) AS precio, 
                       COALESCE(t.avance, 0) AS avance, 
                       COALESCE(t.total_ventas, 0) AS total_ventas,
                       t.fecha_pub, t.notas, t.contrato,
                       COALESCE(p.nombre_pub, 'Sin Editorial') AS editorial
                FROM {$this->table} t
                LEFT JOIN publicadores p ON t.id_pub COLLATE utf8mb4_unicode_ci = p.id_pub COLLATE utf8mb4_unicode_ci
                ORDER BY t.titulo ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll() ?: [];
    }

    /**
     * Obtiene un libro por su código
     */
    public function getById(string $id): ?array {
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
     * Obtiene los autores vinculados a un libro desde titulo_autor + autores
     */
    public function getAutoresByTitulo(string $id): array {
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
     * Lista las editoriales para el selector dinámico
     */
    public function getPublicadores(): array {
        $sql = "SELECT id_pub, nombre_pub, ciudad, estado FROM publicadores ORDER BY nombre_pub ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll() ?: [];
    }

    /**
     * Verifica si un código de libro ya existe
     */
    public function exists(string $id): bool {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE id_titulo = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        $stmt->execute();
        return (int)$stmt->fetchColumn() > 0;
    }

    /**
     * Registra un nuevo libro en el catálogo
     */
    public function create(array $datos): bool {
        $sql = "INSERT INTO {$this->table} 
                (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato) 
                VALUES 
                (:id_titulo, :titulo, :tipo, :id_pub, :precio, :avance, :total_ventas, :notas, :fecha_pub, :contrato)";

        $stmt = $this->db->prepare($sql);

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

        return $stmt->execute();
    }

    /**
     * Actualiza un libro existente
     */
    public function update(string $id, array $datos): bool {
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

        $titulo   = substr(trim($datos['titulo'] ?? ''), 0, 60);
        $tipo     = substr(trim($datos['tipo'] ?? 'business'), 0, 15);
        $id_pub   = substr(trim($datos['id_pub'] ?? ''), 0, 4);
        $precio   = (float)($datos['precio'] ?? 0.0);
        $avance   = (float)($datos['avance'] ?? 0.0);
        $ventas   = (int)($datos['total_ventas'] ?? 0);
        $fecha    = !empty($datos['fecha_pub']) ? date('Y-m-d H:i:s', strtotime($datos['fecha_pub'])) : date('Y-m-d H:i:s');
        $notas    = substr(trim($datos['notas'] ?? ''), 0, 255);
        $contrato = substr(trim($datos['contrato'] ?? '1'), 0, 1);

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
     * Elimina un libro y sus referencias en detalle_venta, titulo_autor y derechos
     */
    public function delete(string $id): bool {
        $this->db->prepare("DELETE FROM detalle_venta WHERE id_titulo = :id")->execute([':id' => $id]);
        $this->db->prepare("DELETE FROM titulo_autor WHERE id_titulo = :id")->execute([':id' => $id]);
        $this->db->prepare("DELETE FROM derechos WHERE id_titulo = :id")->execute([':id' => $id]);

        $sql = "DELETE FROM {$this->table} WHERE id_titulo = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        return $stmt->execute();
    }

    public function count(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM {$this->table}")->fetchColumn();
    }

    public function avgPrecio(): float {
        return (float)$this->db->query("SELECT COALESCE(AVG(precio), 0) FROM {$this->table} WHERE precio IS NOT NULL")->fetchColumn();
    }

    public function totalVentas(): int {
        return (int)$this->db->query("SELECT COALESCE(SUM(total_ventas), 0) FROM {$this->table}")->fetchColumn();
    }

    public function totalIngresos(): float {
        return (float)$this->db->query("SELECT COALESCE(SUM(COALESCE(precio, 0) * COALESCE(total_ventas, 0)), 0) FROM {$this->table}")->fetchColumn();
    }
}
