<?php
/**
 * ============================================================================
 * MODELO: Tienda.php (Sucursales / Puntos de Venta)
 * ============================================================================
 * Gestiona la tabla 'tiendas' del esquema oficial:
 * (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
 */
class Tienda {
    private ?PDO $db = null;
    private string $table = "tiendas";

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Lista todas las tiendas ordenadas alfabéticamente
     */
    public function getAll(): array {
        $sql = "SELECT id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos 
                FROM {$this->table} 
                ORDER BY nombre_tienda ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll() ?: [];
    }

    /**
     * Obtiene una tienda específica por su código
     */
    public function getById(string $id): ?array {
        $sql = "SELECT id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos 
                FROM {$this->table} 
                WHERE id_tienda = :id 
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        $stmt->execute();
        $resultado = $stmt->fetch();
        return $resultado ?: null;
    }

    /**
     * Comprueba si un ID de tienda ya existe
     */
    public function exists(string $id): bool {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE id_tienda = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        $stmt->execute();
        return (int)$stmt->fetchColumn() > 0;
    }

    /**
     * Registra una nueva tienda
     */
    public function create(array $datos): bool {
        $sql = "INSERT INTO {$this->table} 
                (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos) 
                VALUES 
                (:id_tienda, :nombre_tienda, :direcc_tienda, :ciudad, :estado, :pais, :cod_postal, :terminos)";

        $stmt = $this->db->prepare($sql);
        $id       = substr(trim($datos['id_tienda'] ?? ''), 0, 4);
        $nombre   = substr(trim($datos['nombre_tienda'] ?? ''), 0, 40);
        $direcc   = substr(trim($datos['direcc_tienda'] ?? ''), 0, 40);
        $ciudad   = substr(trim($datos['ciudad'] ?? ''), 0, 15);
        $estado   = substr(strtoupper(trim($datos['estado'] ?? '')), 0, 2);
        $pais     = substr(strtoupper(trim($datos['pais'] ?? 'USA')), 0, 3);
        $cp       = substr(trim($datos['cod_postal'] ?? ''), 0, 5);
        $terminos = substr(trim($datos['terminos'] ?? 'Net 30'), 0, 6);

        $stmt->bindParam(':id_tienda', $id, PDO::PARAM_STR);
        $stmt->bindParam(':nombre_tienda', $nombre, PDO::PARAM_STR);
        $stmt->bindParam(':direcc_tienda', $direcc, PDO::PARAM_STR);
        $stmt->bindParam(':ciudad', $ciudad, PDO::PARAM_STR);
        $stmt->bindParam(':estado', $estado, PDO::PARAM_STR);
        $stmt->bindParam(':pais', $pais, PDO::PARAM_STR);
        $stmt->bindParam(':cod_postal', $cp, PDO::PARAM_STR);
        $stmt->bindParam(':terminos', $terminos, PDO::PARAM_STR);

        return $stmt->execute();
    }

    /**
     * Actualiza los datos de una tienda existente
     */
    public function update(string $id, array $datos): bool {
        $sql = "UPDATE {$this->table} 
                SET nombre_tienda = :nombre_tienda, 
                    direcc_tienda = :direcc_tienda, 
                    ciudad = :ciudad, 
                    estado = :estado, 
                    pais = :pais,
                    cod_postal = :cod_postal,
                    terminos = :terminos
                WHERE id_tienda = :id";

        $stmt = $this->db->prepare($sql);
        $nombre   = substr(trim($datos['nombre_tienda'] ?? ''), 0, 40);
        $direcc   = substr(trim($datos['direcc_tienda'] ?? ''), 0, 40);
        $ciudad   = substr(trim($datos['ciudad'] ?? ''), 0, 15);
        $estado   = substr(strtoupper(trim($datos['estado'] ?? '')), 0, 2);
        $pais     = substr(strtoupper(trim($datos['pais'] ?? 'USA')), 0, 3);
        $cp       = substr(trim($datos['cod_postal'] ?? ''), 0, 5);
        $terminos = substr(trim($datos['terminos'] ?? 'Net 30'), 0, 6);

        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        $stmt->bindParam(':nombre_tienda', $nombre, PDO::PARAM_STR);
        $stmt->bindParam(':direcc_tienda', $direcc, PDO::PARAM_STR);
        $stmt->bindParam(':ciudad', $ciudad, PDO::PARAM_STR);
        $stmt->bindParam(':estado', $estado, PDO::PARAM_STR);
        $stmt->bindParam(':pais', $pais, PDO::PARAM_STR);
        $stmt->bindParam(':cod_postal', $cp, PDO::PARAM_STR);
        $stmt->bindParam(':terminos', $terminos, PDO::PARAM_STR);

        return $stmt->execute();
    }

    /**
     * Elimina una tienda y sus registros dependientes
     */
    public function delete(string $id): bool {
        $this->db->prepare("DELETE FROM detalle_venta WHERE id_tienda = :id")->execute([':id' => $id]);
        $this->db->prepare("DELETE FROM ventas WHERE id_tienda = :id")->execute([':id' => $id]);
        $this->db->prepare("DELETE FROM descuento WHERE id_tienda = :id")->execute([':id' => $id]);

        $sql = "DELETE FROM {$this->table} WHERE id_tienda = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        return $stmt->execute();
    }

    /**
     * Retorna el conteo total de tiendas registradas
     */
    public function count(): int {
        $stmt = $this->db->query("SELECT COUNT(*) FROM {$this->table}");
        return (int)$stmt->fetchColumn();
    }
}
