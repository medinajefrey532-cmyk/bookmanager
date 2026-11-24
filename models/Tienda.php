<?php
/**
 * Modelo Tienda
 * Representa la entidad Tienda y encapsula todas las operaciones CRUD.
 * Utiliza estrictamente sentencias preparadas de PDO para garantizar la seguridad.
 */
class Tienda {
    private ?PDO $db = null;
    private string $table = "tiendas";

    // Propiedades de la entidad
    private ?string $id_tienda = null;
    private ?string $nombre_tienda = null;
    private ?string $direccion = null;
    private ?string $ciudad = null;
    private ?string $estado = null;
    private ?string $codigo_postal = null;

    /**
     * Constructor que recibe la conexión PDO
     * @param PDO $db
     */
    public function __construct(PDO $db) {
        $this->db = $db;
    }

    // Getters y Setters
    public function getIdTienda(): ?string { return $this->id_tienda; }
    public function setIdTienda(?string $id): void { $this->id_tienda = trim((string)$id); }

    public function getNombreTienda(): ?string { return $this->nombre_tienda; }
    public function setNombreTienda(?string $nombre): void { $this->nombre_tienda = trim((string)$nombre); }

    public function getDireccion(): ?string { return $this->direccion; }
    public function setDireccion(?string $direccion): void { $this->direccion = trim((string)$direccion); }

    public function getCiudad(): ?string { return $this->ciudad; }
    public function setCiudad(?string $ciudad): void { $this->ciudad = trim((string)$ciudad); }

    public function getEstado(): ?string { return $this->estado; }
    public function setEstado(?string $estado): void { $this->estado = trim((string)$estado); }

    public function getCodigoPostal(): ?string { return $this->codigo_postal; }
    public function setCodigoPostal(?string $cp): void { $this->codigo_postal = trim((string)$cp); }

    /**
     * Obtiene todas las tiendas registradas
     * @return array
     */
    public function getAll(): array {
        $sql = "SELECT id_tienda, nombre_tienda, direccion, ciudad, estado, codigo_postal 
                FROM {$this->table} 
                ORDER BY nombre_tienda ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Obtiene una tienda por su ID
     * @param string $id
     * @return array|null
     */
    public function getById(string $id): ?array {
        $sql = "SELECT id_tienda, nombre_tienda, direccion, ciudad, estado, codigo_postal 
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
     * Verifica si un ID de tienda ya existe
     * @param string $id
     * @return bool
     */
    public function exists(string $id): bool {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE id_tienda = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        $stmt->execute();
        return (int)$stmt->fetchColumn() > 0;
    }

    /**
     * Crea un nuevo registro de tienda
     * @param array $datos
     * @return bool
     */
    public function create(array $datos): bool {
        $sql = "INSERT INTO {$this->table} (id_tienda, nombre_tienda, direccion, ciudad, estado, codigo_postal) 
                VALUES (:id_tienda, :nombre_tienda, :direccion, :ciudad, :estado, :codigo_postal)";
        
        $stmt = $this->db->prepare($sql);

        $id = trim($datos['id_tienda'] ?? '');
        $nombre = trim($datos['nombre_tienda'] ?? '');
        $direccion = trim($datos['direccion'] ?? '');
        $ciudad = trim($datos['ciudad'] ?? '');
        $estado = trim($datos['estado'] ?? '');
        $cp = trim($datos['codigo_postal'] ?? '');

        $stmt->bindParam(':id_tienda', $id, PDO::PARAM_STR);
        $stmt->bindParam(':nombre_tienda', $nombre, PDO::PARAM_STR);
        $stmt->bindParam(':direccion', $direccion, PDO::PARAM_STR);
        $stmt->bindParam(':ciudad', $ciudad, PDO::PARAM_STR);
        $stmt->bindParam(':estado', $estado, PDO::PARAM_STR);
        $stmt->bindParam(':codigo_postal', $cp, PDO::PARAM_STR);

        return $stmt->execute();
    }

    /**
     * Actualiza una tienda existente
     * @param string $id
     * @param array $datos
     * @return bool
     */
    public function update(string $id, array $datos): bool {
        $sql = "UPDATE {$this->table} 
                SET nombre_tienda = :nombre_tienda, 
                    direccion = :direccion, 
                    ciudad = :ciudad, 
                    estado = :estado, 
                    codigo_postal = :codigo_postal 
                WHERE id_tienda = :id";

        $stmt = $this->db->prepare($sql);

        $nombre = trim($datos['nombre_tienda'] ?? '');
        $direccion = trim($datos['direccion'] ?? '');
        $ciudad = trim($datos['ciudad'] ?? '');
        $estado = trim($datos['estado'] ?? '');
        $cp = trim($datos['codigo_postal'] ?? '');

        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        $stmt->bindParam(':nombre_tienda', $nombre, PDO::PARAM_STR);
        $stmt->bindParam(':direccion', $direccion, PDO::PARAM_STR);
        $stmt->bindParam(':ciudad', $ciudad, PDO::PARAM_STR);
        $stmt->bindParam(':estado', $estado, PDO::PARAM_STR);
        $stmt->bindParam(':codigo_postal', $cp, PDO::PARAM_STR);

        return $stmt->execute();
    }

    /**
     * Elimina una tienda por su ID
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool {
        $sql = "DELETE FROM {$this->table} WHERE id_tienda = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        return $stmt->execute();
    }

    /**
     * Retorna el número total de tiendas registradas
     * @return int
     */
    public function count(): int {
        $sql = "SELECT COUNT(*) FROM {$this->table}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }
}
