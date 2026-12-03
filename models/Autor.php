<?php
/**
 * ============================================================================
 * MODELO: Autor.php (Autores y Biografías)
 * ============================================================================
 * Gestiona la tabla 'autores' junto con 'biografias' y 'titulo_autor' del
 * esquema oficial de la base de datos.
 */

class Autor {
    private ?PDO $db = null;
    private string $table = "autores";

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Lista todos los autores con su biografía y cantidad de libros publicados
     */
    public function getAll(): array {
        $sql = "SELECT a.id_autor, a.nombre, a.apellido, a.telefono, a.direccion, 
                       a.ciudad, a.estado, a.pais, a.cod_postal,
                       COALESCE(b.biografia, '') AS biografia,
                       COUNT(ta.id_titulo) AS total_libros
                FROM {$this->table} a
                LEFT JOIN biografias b ON a.id_autor COLLATE utf8mb4_unicode_ci = b.id_autor COLLATE utf8mb4_unicode_ci
                LEFT JOIN titulo_autor ta ON a.id_autor COLLATE utf8mb4_unicode_ci = ta.id_autor COLLATE utf8mb4_unicode_ci
                GROUP BY a.id_autor, a.nombre, a.apellido, a.telefono, a.direccion, a.ciudad, a.estado, a.pais, a.cod_postal, b.biografia
                ORDER BY a.apellido ASC, a.nombre ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll() ?: [];
    }

    /**
     * Retorna el conteo total de autores
     */
    public function count(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM {$this->table}")->fetchColumn();
    }
}
