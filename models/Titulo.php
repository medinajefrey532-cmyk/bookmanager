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

    public function __construct(PDO $db) {
        $this->db = $db;
    }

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

    public function getVentasAnuales(): ?int { return $this->ventas_anuales; }
    public function setVentasAnuales(?int $v): void { $this->ventas_anuales = $v !== null ? (int)$v : 0; }

    public function getAll(): array {
        $sql = "SELECT t.id_titulo, t.titulo, t.tipo, t.id_pub, t.precio, 
                       t.avance, t.regalias, 
                       COALESCE((SELECT SUM(v.cantidad) FROM ventas v WHERE v.id_titulo = t.id_titulo), t.ventas_anuales, 0) AS ventas_anuales,
                       t.fecha_pub, t.notas,
                       COALESCE(p.nombre_pub, 'Sin Editorial') AS editorial
                FROM {$this->table} t
                LEFT JOIN publicadores p ON t.id_pub = p.id_pub
                ORDER BY t.titulo ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll() ?: [];
    }

    public function getById(string $id): ?array {
        $sql = "SELECT t.id_titulo, t.titulo, t.tipo, t.id_pub, t.precio, 
                       t.avance, t.regalias, 
                       COALESCE((SELECT SUM(v.cantidad) FROM ventas v WHERE v.id_titulo = t.id_titulo), t.ventas_anuales, 0) AS ventas_anuales,
                       t.fecha_pub, t.notas,
                       COALESCE(p.nombre_pub, 'Sin Editorial') AS editorial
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

    public function getPublicadores(): array {
        $sql = "SELECT id_pub, nombre_pub, pais FROM publicadores ORDER BY nombre_pub ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll() ?: [];
    }

    public function exists(string $id): bool {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE id_titulo = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        $stmt->execute();
        return (int)$stmt->fetchColumn() > 0;
    }

    /**
     * Esta función inserta un nuevo libro y garantiza que quede entrelazado con el historial de ventas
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

        $resultado = $stmt->execute();

        // Si se guardó el libro, garantizamos su entrelazado inmediato en el historial de ventas
        if ($resultado) {
            try {
                // Si se asignó cantidad inicial mayor a 0 la usamos, de lo contrario asignamos un lote inicial de 10
                $cantInicial = ($ventas > 0) ? $ventas : 10;
                if ($ventas === 0) {
                    $this->db->exec("UPDATE {$this->table} SET ventas_anuales = {$cantInicial} WHERE id_titulo = " . $this->db->quote($id));
                }

                // Buscamos la primera tienda disponible para asociar el lote inicial
                $tiendaStmt = $this->db->query("SELECT id_tienda FROM tiendas LIMIT 1");
                $tiendaId = $tiendaStmt->fetchColumn() ?: 'TND01';
                $totalInicial = $precio * $cantInicial;

                $vntStmt = $this->db->prepare("
                    INSERT INTO ventas (id_tienda, id_titulo, cantidad, precio_unitario, total, fecha_venta, notas)
                    VALUES (:tnd, :tit, :cant, :prec, :tot, NOW(), 'Lote inicial de lanzamiento y distribución')
                ");
                $vntStmt->bindParam(':tnd', $tiendaId, PDO::PARAM_STR);
                $vntStmt->bindParam(':tit', $id, PDO::PARAM_STR);
                $vntStmt->bindParam(':cant', $cantInicial, PDO::PARAM_INT);
                $vntStmt->bindParam(':prec', $precio);
                $vntStmt->bindParam(':tot', $totalInicial);
                $vntStmt->execute();
            } catch (Exception $e) {
                // Silencioso para no bloquear la creación
            }
        }

        return $resultado;
    }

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

    public function delete(string $id): bool {
        // Al eliminar un libro, eliminamos también sus registros en ventas para mantener la integridad
        $stmtV = $this->db->prepare("DELETE FROM ventas WHERE id_titulo = :id");
        $stmtV->bindParam(':id', $id, PDO::PARAM_STR);
        $stmtV->execute();

        $sql = "DELETE FROM {$this->table} WHERE id_titulo = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        return $stmt->execute();
    }

    public function count(): int {
        $sql = "SELECT COUNT(*) FROM {$this->table}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    public function avgPrecio(): float {
        $sql = "SELECT AVG(precio) FROM {$this->table}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return (float)$stmt->fetchColumn();
    }

    public function totalVentas(): int {
        try {
            // Calcula la suma real de todas las copias vendidas en el historial
            $sql = "SELECT COALESCE(SUM(cantidad), 0) FROM ventas";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            $res = (int)$stmt->fetchColumn();
            if ($res > 0) return $res;
        } catch (Exception $e) {}

        $sql = "SELECT SUM(ventas_anuales) FROM {$this->table}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    public function totalIngresos(): float {
        try {
            // Calcula el dinero total real generado en el historial de transacciones
            $sql = "SELECT COALESCE(SUM(total), 0.0) FROM ventas";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            $res = (float)$stmt->fetchColumn();
            if ($res > 0) return $res;
        } catch (Exception $e) {}

        $sql = "SELECT SUM(precio * ventas_anuales) FROM {$this->table}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return (float)$stmt->fetchColumn();
    }
}
