<?php
/**
 * ============================================================================
 * MODELO: Tienda.php (Sucursales / Puntos de Venta)
 * ============================================================================
 * @author Jefrey Encarnación - Matrícula: 100687695
 * Gestiona las operaciones CRUD sobre la tabla 'tiendas' del esquema oficial:
 * (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos).
 */
class Tienda {
    // Estas propiedades almacenan la conexión PDO activa y el nombre de la tabla
    private ?PDO $db = null;
    private string $table = "tiendas";

    // Estas propiedades privadas encapsulan las columnas de la entidad Tienda
    private ?string $id_tienda = null;
    private ?string $nombre_tienda = null;
    private ?string $direcc_tienda = null;
    private ?string $ciudad = null;
    private ?string $estado = null;
    private ?string $pais = null;
    private ?string $cod_postal = null;
    private ?string $terminos = null;

    /**
     * Este constructor recibe la conexión PDO mediante inyección de dependencias
     */
    public function __construct(PDO $db) {
        $this->db = $db;
    }

    // Estos métodos getters y setters encapsulan el acceso a las propiedades privadas
    public function getIdTienda(): ?string { return $this->id_tienda; }
    public function setIdTienda(?string $id): void { $this->id_tienda = trim((string)$id); }
    public function getNombreTienda(): ?string { return $this->nombre_tienda; }
    public function setNombreTienda(?string $nombre): void { $this->nombre_tienda = trim((string)$nombre); }
    public function getDireccTienda(): ?string { return $this->direcc_tienda; }
    public function setDireccTienda(?string $dir): void { $this->direcc_tienda = trim((string)$dir); }
    public function getCiudad(): ?string { return $this->ciudad; }
    public function setCiudad(?string $ciudad): void { $this->ciudad = trim((string)$ciudad); }
    public function getEstado(): ?string { return $this->estado; }
    public function setEstado(?string $estado): void { $this->estado = trim((string)$estado); }
    public function getPais(): ?string { return $this->pais; }
    public function setPais(?string $pais): void { $this->pais = trim((string)$pais); }
    public function getCodPostal(): ?string { return $this->cod_postal; }
    public function setCodPostal(?string $cp): void { $this->cod_postal = trim((string)$cp); }
    public function getTerminos(): ?string { return $this->terminos; }
    public function setTerminos(?string $t): void { $this->terminos = trim((string)$t); }

    /**
     * Este método obtiene todas las tiendas ordenadas alfabéticamente por nombre
     */
    public function getAll(): array {
        // Esta consulta selecciona todas las columnas de la tabla tiendas
        $sql = "SELECT id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos 
                FROM {$this->table} 
                ORDER BY nombre_tienda ASC";
        // Esta línea prepara y ejecuta la sentencia en MySQL
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        // Esta línea devuelve el arreglo asociativo con todas las tiendas
        return $stmt->fetchAll() ?: [];
    }

    /**
     * Este método busca los datos de una tienda específica según su código
     */
    public function getById(string $id): ?array {
        // Esta consulta filtra por id_tienda usando un marcador preparado
        $sql = "SELECT id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos 
                FROM {$this->table} 
                WHERE id_tienda = :id 
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        // Esta línea enlaza el valor del código de tienda al parámetro :id
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        $stmt->execute();
        $resultado = $stmt->fetch();
        // Esta línea retorna la fila encontrada o null si no existe
        return $resultado ?: null;
    }

    /**
     * Este método comprueba si ya existe una tienda registrada con el mismo código
     */
    public function exists(string $id): bool {
        // Esta consulta cuenta cuántas filas coinciden con el código recibido
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE id_tienda = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        $stmt->execute();
        // Esta línea devuelve true si el conteo es mayor que cero
        return (int)$stmt->fetchColumn() > 0;
    }

    /**
     * Este método inserta una nueva tienda en la base de datos
     */
    public function create(array $datos): bool {
        // Esta sentencia INSERT registra una sucursal con parámetros preparados
        $sql = "INSERT INTO {$this->table} 
                (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos) 
                VALUES 
                (:id_tienda, :nombre_tienda, :direcc_tienda, :ciudad, :estado, :pais, :cod_postal, :terminos)";

        $stmt = $this->db->prepare($sql);
        // Estas líneas limpian espacios y ajustan la longitud al tamaño exacto de cada columna
        $id       = substr(trim($datos['id_tienda'] ?? ''), 0, 4);
        $nombre   = substr(trim($datos['nombre_tienda'] ?? ''), 0, 40);
        $direcc   = substr(trim($datos['direcc_tienda'] ?? ''), 0, 40);
        $ciudad   = substr(trim($datos['ciudad'] ?? ''), 0, 15);
        $estado   = substr(strtoupper(trim($datos['estado'] ?? '')), 0, 2);
        $pais     = substr(strtoupper(trim($datos['pais'] ?? 'USA')), 0, 3);
        $cp       = substr(trim($datos['cod_postal'] ?? ''), 0, 5);
        $terminos = substr(trim($datos['terminos'] ?? 'Net 30'), 0, 6);

        // Estas líneas vinculan cada variable con su respectivo marcador SQL
        $stmt->bindParam(':id_tienda', $id, PDO::PARAM_STR);
        $stmt->bindParam(':nombre_tienda', $nombre, PDO::PARAM_STR);
        $stmt->bindParam(':direcc_tienda', $direcc, PDO::PARAM_STR);
        $stmt->bindParam(':ciudad', $ciudad, PDO::PARAM_STR);
        $stmt->bindParam(':estado', $estado, PDO::PARAM_STR);
        $stmt->bindParam(':pais', $pais, PDO::PARAM_STR);
        $stmt->bindParam(':cod_postal', $cp, PDO::PARAM_STR);
        $stmt->bindParam(':terminos', $terminos, PDO::PARAM_STR);

        // Esta línea ejecuta la inserción y retorna el resultado booleano
        return $stmt->execute();
    }

    /**
     * Este método actualiza los datos de una tienda existente
     */
    public function update(string $id, array $datos): bool {
        // Esta sentencia UPDATE modifica los campos de la tienda filtrando por id_tienda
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
        // Estas líneas sanean los nuevos valores recibidos del formulario
        $nombre   = substr(trim($datos['nombre_tienda'] ?? ''), 0, 40);
        $direcc   = substr(trim($datos['direcc_tienda'] ?? ''), 0, 40);
        $ciudad   = substr(trim($datos['ciudad'] ?? ''), 0, 15);
        $estado   = substr(strtoupper(trim($datos['estado'] ?? '')), 0, 2);
        $pais     = substr(strtoupper(trim($datos['pais'] ?? 'USA')), 0, 3);
        $cp       = substr(trim($datos['cod_postal'] ?? ''), 0, 5);
        $terminos = substr(trim($datos['terminos'] ?? 'Net 30'), 0, 6);

        // Estas líneas asignan los valores a los parámetros de la consulta preparada
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        $stmt->bindParam(':nombre_tienda', $nombre, PDO::PARAM_STR);
        $stmt->bindParam(':direcc_tienda', $direcc, PDO::PARAM_STR);
        $stmt->bindParam(':ciudad', $ciudad, PDO::PARAM_STR);
        $stmt->bindParam(':estado', $estado, PDO::PARAM_STR);
        $stmt->bindParam(':pais', $pais, PDO::PARAM_STR);
        $stmt->bindParam(':cod_postal', $cp, PDO::PARAM_STR);
        $stmt->bindParam(':terminos', $terminos, PDO::PARAM_STR);

        // Esta línea ejecuta la actualización en la base de datos
        return $stmt->execute();
    }

    /**
     * Este método elimina una tienda y sus registros relacionados en ventas y descuentos
     */
    public function delete(string $id): bool {
        // Estas líneas eliminan primero los registros dependientes para mantener la integridad
        $this->db->prepare("DELETE FROM detalle_venta WHERE id_tienda = :id")->execute([':id' => $id]);
        $this->db->prepare("DELETE FROM ventas WHERE id_tienda = :id")->execute([':id' => $id]);
        $this->db->prepare("DELETE FROM descuento WHERE id_tienda = :id")->execute([':id' => $id]);

        // Esta sentencia borra finalmente la tienda de la tabla principal
        $sql = "DELETE FROM {$this->table} WHERE id_tienda = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        return $stmt->execute();
    }

    /**
     * Este método retorna el número total de tiendas registradas
     */
    public function count(): int {
        $stmt = $this->db->query("SELECT COUNT(*) FROM {$this->table}");
        return (int)$stmt->fetchColumn();
    }
}
