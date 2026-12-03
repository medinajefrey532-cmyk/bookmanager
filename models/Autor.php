<?php
/**
 * ============================================================================
 * MODELO: Autor.php (Autores y Biografías)
 * ============================================================================
 * @author Jefrey Encarnación - Matrícula: 100687695
 * Gestiona las consultas sobre las tablas 'autores', 'biografias' y 'titulo_autor'.
 */

class Autor {
    // Estas propiedades almacenan la conexión PDO y el nombre de la tabla principal
    private ?PDO $db = null;
    private string $table = "autores";

    // Estas propiedades privadas encapsulan los campos de la entidad Autor
    private ?string $id_autor = null;
    private ?string $nombre = null;
    private ?string $apellido = null;
    private ?string $ciudad = null;

    /**
     * Este constructor recibe la conexión PDO mediante inyección de dependencias
     */
    public function __construct(PDO $db) {
        $this->db = $db;
    }

    // Estos métodos getters y setters encapsulan el acceso a las propiedades privadas
    public function getIdAutor(): ?string { return $this->id_autor; }
    public function setIdAutor(?string $id): void { $this->id_autor = trim((string)$id); }
    public function getNombre(): ?string { return $this->nombre; }
    public function setNombre(?string $nombre): void { $this->nombre = trim((string)$nombre); }
    public function getApellido(): ?string { return $this->apellido; }
    public function setApellido(?string $apellido): void { $this->apellido = trim((string)$apellido); }
    public function getCiudad(): ?string { return $this->ciudad; }
    public function setCiudad(?string $ciudad): void { $this->ciudad = trim((string)$ciudad); }

    /**
     * Este método obtiene todos los autores con su biografía y el total de libros asociados
     */
    public function getAll(): array {
        // Esta consulta une autores con biografias y cuenta sus libros en titulo_autor
        $sql = "SELECT a.id_autor, a.nombre, a.apellido, a.telefono, a.direccion, 
                       a.ciudad, a.estado, a.pais, a.cod_postal,
                       COALESCE(b.biografia, '') AS biografia,
                       COUNT(ta.id_titulo) AS total_libros
                FROM {$this->table} a
                LEFT JOIN biografias b ON a.id_autor COLLATE utf8mb4_unicode_ci = b.id_autor COLLATE utf8mb4_unicode_ci
                LEFT JOIN titulo_autor ta ON a.id_autor COLLATE utf8mb4_unicode_ci = ta.id_autor COLLATE utf8mb4_unicode_ci
                GROUP BY a.id_autor, a.nombre, a.apellido, a.telefono, a.direccion, a.ciudad, a.estado, a.pais, a.cod_postal, b.biografia
                ORDER BY a.apellido ASC, a.nombre ASC";
        // Esta línea prepara la sentencia SQL en PDO
        $stmt = $this->db->prepare($sql);
        // Esta línea ejecuta la consulta en MySQL
        $stmt->execute();
        // Esta línea retorna el arreglo con todos los registros encontrados
        return $stmt->fetchAll() ?: [];
    }

    /**
     * Este método retorna la cantidad total de autores registrados en la tabla
     */
    public function count(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM {$this->table}")->fetchColumn();
    }
}
