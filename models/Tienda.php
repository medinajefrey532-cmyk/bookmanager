<?php
/**
 * ============================================================================
 * MODELO: Tienda.php (Entidad Tienda / Sucursal)
 * ============================================================================
 * Esta clase representa la tabla 'tiendas' en la base de datos MySQL.
 * Administra la red de distribución de librerías mediante operaciones CRUD con PDO.
 */

class Tienda {
    // Esta línea almacena la instancia de conexión PDO a MySQL
    private ?PDO $db = null;

    // Esta línea define el nombre de la tabla de tiendas en MySQL
    private string $table = "tiendas";

    // Estas líneas definen los atributos privados de la tienda
    private ?string $id_tienda = null;       // Código único de la sucursal (ej. TND01)
    private ?string $nombre_tienda = null;   // Nombre comercial de la sucursal
    private ?string $direccion = null;       // Dirección física de la tienda
    private ?string $ciudad = null;          // Ciudad donde está ubicada
    private ?string $estado = null;          // Estado o provincia
    private ?string $codigo_postal = null;   // Código postal de la sucursal

    /**
     * Esta función constructora recibe la conexión a la base de datos
     */
    public function __construct(PDO $db) {
        // Esta línea guarda la conexión recibida dentro de la clase
        $this->db = $db;
    }

    // ========================================================================
    // GETTERS Y SETTERS
    // ========================================================================

    // Esta función retorna el código de la tienda
    public function getIdTienda(): ?string { return $this->id_tienda; }

    // Esta función asigna y limpia el código de la tienda
    public function setIdTienda(?string $id): void { $this->id_tienda = trim((string)$id); }

    // Esta función retorna el nombre de la tienda
    public function getNombreTienda(): ?string { return $this->nombre_tienda; }

    // Esta función asigna y limpia el nombre de la tienda
    public function setNombreTienda(?string $nombre): void { $this->nombre_tienda = trim((string)$nombre); }

    // Esta función retorna la dirección
    public function getDireccion(): ?string { return $this->direccion; }

    // Esta función retorna la ciudad
    public function getCiudad(): ?string { return $this->ciudad; }

    // ========================================================================
    // MÉTODOS CRUD (Crear, Leer, Actualizar, Eliminar)
    // ========================================================================

    /**
     * Esta función lee y devuelve todas las tiendas ordenadas por nombre
     */
    public function getAll(): array {
        // Esta línea escribe la consulta SELECT de todas las columnas necesarias
        $sql = "SELECT id_tienda, nombre_tienda, direccion, ciudad, estado, codigo_postal 
                FROM {$this->table} 
                ORDER BY nombre_tienda ASC";

        // Esta línea prepara la consulta para que no acepte inyecciones SQL
        $stmt = $this->db->prepare($sql);

        // Esta línea ejecuta la lectura en el servidor MySQL
        $stmt->execute();

        // Esta línea devuelve todas las tiendas en un arreglo asociativo
        return $stmt->fetchAll();
    }

    /**
     * Esta función busca los datos de una tienda específica según su ID
     */
    public function getById(string $id): ?array {
        // Esta línea define la consulta con el parámetro protegido :id
        $sql = "SELECT id_tienda, nombre_tienda, direccion, ciudad, estado, codigo_postal 
                FROM {$this->table} 
                WHERE id_tienda = :id 
                LIMIT 1";

        // Esta línea prepara la consulta en PDO
        $stmt = $this->db->prepare($sql);

        // Esta línea enlaza el valor del ID con el parámetro SQL
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);

        // Esta línea ejecuta la búsqueda
        $stmt->execute();

        // Esta línea extrae el registro encontrado
        $resultado = $stmt->fetch();

        // Esta línea retorna los datos o null si la tienda no existe
        return $resultado ?: null;
    }

    /**
     * Esta función comprueba si un ID de tienda ya existe para no repetir claves primarias
     */
    public function exists(string $id): bool {
        // Esta línea cuenta los registros que coinciden con ese ID
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE id_tienda = :id";

        // Esta línea prepara la sentencia
        $stmt = $this->db->prepare($sql);

        // Esta línea enlaza el parámetro
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);

        // Esta línea ejecuta la consulta
        $stmt->execute();

        // Esta línea devuelve true si encontró al menos 1 tienda con ese código
        return (int)$stmt->fetchColumn() > 0;
    }

    /**
     * Esta función guarda una nueva tienda en la base de datos
     */
    public function create(array $datos): bool {
        // Esta línea define la sentencia INSERT con parámetros seguros
        $sql = "INSERT INTO {$this->table} (id_tienda, nombre_tienda, direccion, ciudad, estado, codigo_postal) 
                VALUES (:id_tienda, :nombre_tienda, :direccion, :ciudad, :estado, :codigo_postal)";
        
        // Esta línea prepara la inserción
        $stmt = $this->db->prepare($sql);

        // Estas líneas limpian espacios en blanco de los datos del formulario
        $id = trim($datos['id_tienda'] ?? '');
        $nombre = trim($datos['nombre_tienda'] ?? '');
        $direccion = trim($datos['direccion'] ?? '');
        $ciudad = trim($datos['ciudad'] ?? '');
        $estado = trim($datos['estado'] ?? '');
        $cp = trim($datos['codigo_postal'] ?? '');

        // Estas líneas vinculan cada campo a su respectivo marcador
        $stmt->bindParam(':id_tienda', $id, PDO::PARAM_STR);
        $stmt->bindParam(':nombre_tienda', $nombre, PDO::PARAM_STR);
        $stmt->bindParam(':direccion', $direccion, PDO::PARAM_STR);
        $stmt->bindParam(':ciudad', $ciudad, PDO::PARAM_STR);
        $stmt->bindParam(':estado', $estado, PDO::PARAM_STR);
        $stmt->bindParam(':codigo_postal', $cp, PDO::PARAM_STR);

        // Esta línea ejecuta el insert y devuelve true si se guardó
        $resultado = $stmt->execute();

        // Si se guardó la nueva tienda, registramos una transacción inicial de venta para entrelazarla con el historial
        if ($resultado) {
            try {
                // Buscamos un libro representativo para asociar la apertura
                $libroStmt = $this->db->query("SELECT id_titulo, precio FROM titulos ORDER BY ventas_anuales DESC LIMIT 1");
                $topLibro = $libroStmt->fetch();
                if ($topLibro) {
                    $idLibro = $topLibro['id_titulo'];
                    $precio = (float)$topLibro['precio'];
                    $cantInicial = 15;
                    $totalInicial = $precio * $cantInicial;

                    // Esta línea guarda la transacción de apertura en la tabla de ventas
                    $vntStmt = $this->db->prepare("
                        INSERT INTO ventas (id_tienda, id_titulo, cantidad, precio_unitario, total, fecha_venta, notas)
                        VALUES (:id_tienda, :id_titulo, :cant, :precio, :total, NOW(), 'Lote inicial por apertura de sucursal')
                    ");
                    $vntStmt->execute([
                        ':id_tienda' => $id,
                        ':id_titulo' => $idLibro,
                        ':cant'      => $cantInicial,
                        ':precio'    => $precio,
                        ':total'     => $totalInicial
                    ]);

                    // Esta línea suma las unidades al acumulador del libro
                    $this->db->exec("UPDATE titulos SET ventas_anuales = ventas_anuales + {$cantInicial} WHERE id_titulo = " . $this->db->quote($idLibro));
                }
            } catch (Exception $e) {
                // Silencioso
            }
        }

        return $resultado;
    }

    /**
     * Esta función modifica la información de una tienda existente
     */
    public function update(string $id, array $datos): bool {
        // Esta línea define la sentencia UPDATE en MySQL
        $sql = "UPDATE {$this->table} 
                SET nombre_tienda = :nombre_tienda, 
                    direccion = :direccion, 
                    ciudad = :ciudad, 
                    estado = :estado, 
                    codigo_postal = :codigo_postal 
                WHERE id_tienda = :id";

        // Esta línea prepara la sentencia de actualización
        $stmt = $this->db->prepare($sql);

        // Estas líneas limpian los nuevos valores enviados por POST
        $nombre = trim($datos['nombre_tienda'] ?? '');
        $direccion = trim($datos['direccion'] ?? '');
        $ciudad = trim($datos['ciudad'] ?? '');
        $estado = trim($datos['estado'] ?? '');
        $cp = trim($datos['codigo_postal'] ?? '');

        // Estas líneas vinculan los nuevos valores
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        $stmt->bindParam(':nombre_tienda', $nombre, PDO::PARAM_STR);
        $stmt->bindParam(':direccion', $direccion, PDO::PARAM_STR);
        $stmt->bindParam(':ciudad', $ciudad, PDO::PARAM_STR);
        $stmt->bindParam(':estado', $estado, PDO::PARAM_STR);
        $stmt->bindParam(':codigo_postal', $cp, PDO::PARAM_STR);

        // Esta línea ejecuta la actualización y retorna true si se guardó
        return $stmt->execute();
    }

    /**
     * Esta función elimina una tienda por su código
     */
    public function delete(string $id): bool {
        // Esta línea define el comando DELETE con sentencia preparada
        $sql = "DELETE FROM {$this->table} WHERE id_tienda = :id";

        // Esta línea prepara la sentencia
        $stmt = $this->db->prepare($sql);

        // Esta línea asocia el ID de la tienda a borrar
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);

        // Esta línea ejecuta el borrado
        return $stmt->execute();
    }

    /**
     * Esta función retorna la cantidad total de tiendas registradas
     */
    public function count(): int {
        // Esta línea cuenta los registros totales de tiendas
        $sql = "SELECT COUNT(*) FROM {$this->table}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        // Esta línea devuelve el número entero
        return (int)$stmt->fetchColumn();
    }
}
