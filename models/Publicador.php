<?php
/**
 * ============================================================================
 * MODELO: Publicador.php (Editorial)
 * ============================================================================
 * @author Jefrey Encarnación - Matrícula: 100687695
 * Gestiona las operaciones de lectura sobre la tabla 'publicadores'.
 */
class Publicador {
    // Estas propiedades almacenan la conexión PDO y el nombre de la tabla
    private ?PDO $db = null;
    private string $table = "publicadores";

    // Estas propiedades privadas encapsulan los campos de la entidad Publicador
    private ?string $id_pub = null;
    private ?string $nombre_pub = null;
    private ?string $ciudad = null;
    private ?string $estado = null;

    /**
     * Este constructor inicializa la conexión a la base de datos
     */
    public function __construct(PDO $db) {
        $this->db = $db;
    }

    // Estos métodos getters y setters encapsulan el acceso a las propiedades privadas
    public function getIdPub(): ?string { return $this->id_pub; }
    public function setIdPub(?string $id): void { $this->id_pub = trim((string)$id); }
    public function getNombrePub(): ?string { return $this->nombre_pub; }
    public function setNombrePub(?string $nombre): void { $this->nombre_pub = trim((string)$nombre); }
    public function getCiudad(): ?string { return $this->ciudad; }
    public function setCiudad(?string $ciudad): void { $this->ciudad = trim((string)$ciudad); }
    public function getEstado(): ?string { return $this->estado; }
    public function setEstado(?string $estado): void { $this->estado = trim((string)$estado); }

    /**
     * Este método obtiene todas las editoriales ordenadas alfabéticamente por nombre
     */
    public function getAll(): array {
        // Esta consulta selecciona los campos principales de la tabla publicadores
        $sql = "SELECT id_pub, nombre_pub, ciudad, estado 
                FROM {$this->table} 
                ORDER BY nombre_pub ASC";
        // Esta línea prepara y ejecuta la sentencia en PDO
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        // Esta línea retorna los resultados o un arreglo vacío
        return $stmt->fetchAll() ?: [];
    }

    /**
     * Este método busca una editorial específica por su identificador
     */
    public function getById(string $id): ?array {
        // Esta consulta filtra por id_pub usando parámetro preparado
        $sql = "SELECT id_pub, nombre_pub, ciudad, estado 
                FROM {$this->table} 
                WHERE id_pub = :id 
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        // Esta línea vincula el parámetro :id de forma segura
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        $stmt->execute();
        $res = $stmt->fetch();
        return $res ?: null;
    }

    /**
     * Este método devuelve el total de editoriales registradas
     */
    public function count(): int {
        $sql = "SELECT COUNT(*) FROM {$this->table}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }
}
