<?php
/**
 * ============================================================================
 * MODELO: Venta.php (Historial y Transacciones de Ventas)
 * ============================================================================
 * Esta clase administra el registro de ventas conectando libros y tiendas.
 * Al registrar una venta:
 * 1. Guarda la transacción detallada en la tabla 'ventas' (historial).
 * 2. Suma automáticamente la cantidad ingresada a las ventas acumuladas del libro.
 */

class Venta {
    // Esta línea guarda la conexión PDO
    private ?PDO $db = null;

    // Esta línea define el nombre de la tabla de ventas
    private string $table = "ventas";

    /**
     * Esta función constructora recibe la conexión a la base de datos
     */
    public function __construct(PDO $db) {
        // Esta línea asigna la conexión a la propiedad de la clase
        $this->db = $db;
    }

    /**
     * Esta función registra una nueva venta y actualiza automáticamente el acumulador del libro
     */
    public function registrar(string $id_tienda, string $id_titulo, int $cantidad, ?string $notas = null): bool {
        // Esta validación comprueba que la cantidad vendida sea al menos 1
        if ($cantidad <= 0) {
            return false;
        }

        try {
            // Esta línea inicia una transacción SQL para que ambas operaciones se hagan juntas de forma segura
            $this->db->beginTransaction();

            // Esta línea busca el precio actual del libro
            $stmtLibro = $this->db->prepare("SELECT precio FROM titulos WHERE id_titulo = :id LIMIT 1");
            $stmtLibro->bindParam(':id', $id_titulo, PDO::PARAM_STR);
            $stmtLibro->execute();
            $precio = (float)$stmtLibro->fetchColumn();

            // Esta línea calcula el total monetario de la venta
            $total = $precio * $cantidad;

            // Esta línea define la consulta para guardar la transacción en el historial
            $sqlVenta = "INSERT INTO {$this->table} (id_tienda, id_titulo, cantidad, precio_unitario, total, fecha_venta, notas)
                         VALUES (:id_tienda, :id_titulo, :cantidad, :precio, :total, NOW(), :notas)";
            
            $stmtVenta = $this->db->prepare($sqlVenta);
            $stmtVenta->bindParam(':id_tienda', $id_tienda, PDO::PARAM_STR);
            $stmtVenta->bindParam(':id_titulo', $id_titulo, PDO::PARAM_STR);
            $stmtVenta->bindParam(':cantidad', $cantidad, PDO::PARAM_INT);
            $stmtVenta->bindParam(':precio', $precio);
            $stmtVenta->bindParam(':total', $total);
            $stmtVenta->bindParam(':notas', $notas, PDO::PARAM_STR);
            // Esta línea ejecuta el guardado en el historial
            $stmtVenta->execute();

            // Esta línea suma la cantidad vendida a la columna ventas_anuales del libro
            $sqlUpdate = "UPDATE titulos SET ventas_anuales = ventas_anuales + :cant WHERE id_titulo = :id";
            $stmtUpdate = $this->db->prepare($sqlUpdate);
            $stmtUpdate->bindParam(':cant', $cantidad, PDO::PARAM_INT);
            $stmtUpdate->bindParam(':id', $id_titulo, PDO::PARAM_STR);
            // Esta línea ejecuta la actualización acumulativa del libro
            $stmtUpdate->execute();

            // Esta línea confirma y consolida los cambios en la base de datos
            $this->db->commit();
            return true;

        } catch (Exception $e) {
            // Esta línea revierte los cambios si ocurrió algún fallo
            $this->db->rollBack();
            return false;
        }
    }

    /**
     * Esta función consulta el historial de ventas específico de un libro
     */
    public function getHistorialByTitulo(string $id_titulo): array {
        // Esta línea selecciona las ventas del libro junto con el nombre de la tienda que lo vendió
        $sql = "SELECT v.id_venta, v.cantidad, v.precio_unitario, v.total, v.fecha_venta, v.notas,
                       t.nombre_tienda, t.ciudad
                FROM {$this->table} v
                INNER JOIN tiendas t ON v.id_tienda = t.id_tienda
                WHERE v.id_titulo = :id
                ORDER BY v.fecha_venta DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id_titulo, PDO::PARAM_STR);
        $stmt->execute();
        // Esta línea retorna la lista de ventas del libro
        return $stmt->fetchAll();
    }

    /**
     * Esta función consulta el historial de ventas específico de una tienda
     */
    public function getHistorialByTienda(string $id_tienda): array {
        // Esta línea selecciona las ventas de la tienda junto con el título del libro vendido
        $sql = "SELECT v.id_venta, v.cantidad, v.precio_unitario, v.total, v.fecha_venta, v.notas,
                       b.titulo, b.tipo
                FROM {$this->table} v
                INNER JOIN titulos b ON v.id_titulo = b.id_titulo
                WHERE v.id_tienda = :id
                ORDER BY v.fecha_venta DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id_tienda, PDO::PARAM_STR);
        $stmt->execute();
        // Esta línea retorna la lista de ventas de la tienda
        return $stmt->fetchAll();
    }

    /**
     * Esta función obtiene las ventas más recientes registradas a nivel global
     */
    public function getRecientes(int $limit = 8): array {
        // Esta línea selecciona las últimas transacciones con el nombre del libro y de la tienda
        $sql = "SELECT v.id_venta, v.cantidad, v.precio_unitario, v.total, v.fecha_venta, v.notas,
                       t.nombre_tienda, b.titulo
                FROM {$this->table} v
                INNER JOIN tiendas t ON v.id_tienda = t.id_tienda
                INNER JOIN titulos b ON v.id_titulo = b.id_titulo
                ORDER BY v.fecha_venta DESC
                LIMIT :lim";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        // Esta línea retorna las últimas ventas registradas
        return $stmt->fetchAll();
    }

    /**
     * Esta función cuenta cuántas transacciones de venta se han realizado
     */
    public function countTotalTransacciones(): int {
        $sql = "SELECT COUNT(*) FROM {$this->table}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }
}
