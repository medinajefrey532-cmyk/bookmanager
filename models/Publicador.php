<?php
/**
 * Modelo Publicador (Editorial)
 * Gestiona la información de las editoriales para relacionarlas con los títulos de libros.
 */
class Publicador {
    private ?PDO $db = null;
    private string $table = "publicadores";

    private ?string $id_pub = null;
    private ?string $nombre_pub = null;
    private ?string $ciudad = null;
    private ?string $estado = null;
    private ?string $pais = null;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function getIdPub(): ?string { return $this->id_pub; }
    public function setIdPub(?string $id): void { $this->id_pub = trim((string)$id); }

    public function getNombrePub(): ?string { return $this->nombre_pub; }
    public function setNombrePub(?string $nombre): void { $this->nombre_pub = trim((string)$nombre); }

    public function getCiudad(): ?string { return $this->ciudad; }
    public function setCiudad(?string $ciudad): void { $this->ciudad = trim((string)$ciudad); }

    public function getPais(): ?string { return $this->pais; }
    public function setPais(?string $pais): void { $this->pais = trim((string)$pais); }

    /**
     * Obtiene todos los publicadores/editoriales ordenados por nombre
     * @return array
     */
    public function getAll(): array {
        $sql = "SELECT id_pub, nombre_pub, ciudad, estado, pais 
                FROM {$this->table} 
                ORDER BY nombre_pub ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Obtiene un publicador por ID
     * @param string $id
     * @return array|null
     */
    public function getById(string $id): ?array {
        $sql = "SELECT id_pub, nombre_pub, ciudad, estado, pais 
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
     * @return int
     */
    public function count(): int {
        $sql = "SELECT COUNT(*) FROM {$this->table}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }
}
