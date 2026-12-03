<?php
/**
 * ============================================================================
 * MODELO: Publicador.php (Editorial)
 * ============================================================================
 * Gestiona la tabla 'publicadores' (id_pub, nombre_pub, ciudad, estado).
 */
class Publicador {
    private ?PDO $db = null;
    private string $table = "publicadores";

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Obtiene todos los publicadores/editoriales ordenados por nombre
     */
    public function getAll(): array {
        $sql = "SELECT id_pub, nombre_pub, ciudad, estado 
                FROM {$this->table} 
                ORDER BY nombre_pub ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll() ?: [];
    }

    /**
     * Obtiene un publicador por ID
     */
    public function getById(string $id): ?array {
        $sql = "SELECT id_pub, nombre_pub, ciudad, estado 
                FROM {$this->table} 
                WHERE id_pub = :id 
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        $stmt->execute();
        $res = $stmt->fetch();
        return $res ?: null;
    }

    /**
     * Retorna el conteo total de editoriales
     */
    public function count(): int {
        $sql = "SELECT COUNT(*) FROM {$this->table}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }
}
