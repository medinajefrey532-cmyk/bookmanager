<?php
/**
 * ============================================================================
 * MODELO: Venta.php (Historial y Transacciones de Ventas)
 * ============================================================================
 * Administra el registro de ventas conectando libros y tiendas.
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
        $this->db = $db;
    }

    /**
     * Esta función registra una nueva venta y actualiza automáticamente el acumulador del libro
     */
    public function registrar(string $id_tienda, string $id_titulo, int $cantidad, ?string $notas = null): bool {
        if ($cantidad <= 0) {
            return false;
        }

        try {
            // Esta línea busca el precio actual del libro
            $stmtLibro = $this->db->prepare("SELECT precio FROM titulos WHERE id_titulo = :id LIMIT 1");
            $stmtLibro->bindParam(':id', $id_titulo, PDO::PARAM_STR);
            $stmtLibro->execute();
            $precio = (float)$stmtLibro->fetchColumn();

            // Esta línea calcula el total monetario de la venta
            $total = $precio * $cantidad;

            // Esta línea guarda la transacción en el historial
            $sqlVenta = "INSERT INTO {$this->table} (id_tienda, id_titulo, cantidad, precio_unitario, total, fecha_venta, notas)
                         VALUES (:id_tienda, :id_titulo, :cantidad, :precio, :total, NOW(), :notas)";
            
            $stmtVenta = $this->db->prepare($sqlVenta);
            $stmtVenta->bindParam(':id_tienda', $id_tienda, PDO::PARAM_STR);
            $stmtVenta->bindParam(':id_titulo', $id_titulo, PDO::PARAM_STR);
            $stmtVenta->bindParam(':cantidad', $cantidad, PDO::PARAM_INT);
            $stmtVenta->bindParam(':precio', $precio);
            $stmtVenta->bindParam(':total', $total);
            $stmtVenta->bindParam(':notas', $notas, PDO::PARAM_STR);
            $stmtVenta->execute();

            // Esta línea suma la cantidad vendida a la columna ventas_anuales del libro
            $sqlUpdate = "UPDATE titulos SET ventas_anuales = ventas_anuales + :cant WHERE id_titulo = :id";
            $stmtUpdate = $this->db->prepare($sqlUpdate);
            $stmtUpdate->bindParam(':cant', $cantidad, PDO::PARAM_INT);
            $stmtUpdate->bindParam(':id', $id_titulo, PDO::PARAM_STR);
            $stmtUpdate->execute();

            return true;

        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Esta función permite eliminar una venta específica y resta automáticamente la cantidad del libro
     */
    public function delete(int $id_venta): bool {
        try {
            // Esta línea busca los datos de la venta antes de eliminarla para conocer el libro y la cantidad
            $stmt = $this->db->prepare("SELECT id_titulo, cantidad FROM {$this->table} WHERE id_venta = :id LIMIT 1");
            $stmt->execute([':id' => $id_venta]);
            $venta = $stmt->fetch();

            if ($venta) {
                $idTitulo = $venta['id_titulo'];
                $cantidad = (int)$venta['cantidad'];

                // Esta línea borra el registro de la tabla de ventas
                $del = $this->db->prepare("DELETE FROM {$this->table} WHERE id_venta = :id LIMIT 1");
                $del->execute([':id' => $id_venta]);

                // Esta línea resta la cantidad eliminada al acumulador del libro para mantener la concordancia
                $upd = $this->db->prepare("UPDATE titulos SET ventas_anuales = GREATEST(0, ventas_anuales - :cant) WHERE id_titulo = :id");
                $upd->execute([':cant' => $cantidad, ':id' => $idTitulo]);

                return true;
            }
            return false;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Esta función consulta el historial de ventas específico de un libro
     */
    public function getHistorialByTitulo(string $id_titulo): array {
        $id = trim($id_titulo);
        try {
            $sql = "SELECT v.id_venta, v.cantidad, v.precio_unitario, v.total, v.fecha_venta, v.notas,
                           COALESCE(t.nombre_tienda, v.id_tienda) AS nombre_tienda, 
                           COALESCE(t.ciudad, '') AS ciudad
                    FROM {$this->table} v
                    LEFT JOIN tiendas t ON v.id_tienda COLLATE utf8mb4_unicode_ci = t.id_tienda COLLATE utf8mb4_unicode_ci
                    WHERE v.id_titulo COLLATE utf8mb4_unicode_ci = :id COLLATE utf8mb4_unicode_ci
                    ORDER BY v.fecha_venta DESC";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $id]);
            $res = $stmt->fetchAll();
            if (!empty($res)) {
                return $res;
            }
            
            // Consulta de respaldo directa
            $stmt2 = $this->db->prepare("SELECT * FROM {$this->table} WHERE id_titulo COLLATE utf8mb4_unicode_ci = :id COLLATE utf8mb4_unicode_ci ORDER BY id_venta DESC");
            $stmt2->execute([':id' => $id]);
            return $stmt2->fetchAll() ?: [];
        } catch (Exception $e) {
            try {
                $stmt2 = $this->db->prepare("SELECT * FROM {$this->table} WHERE id_titulo COLLATE utf8mb4_unicode_ci = :id COLLATE utf8mb4_unicode_ci ORDER BY id_venta DESC");
                $stmt2->execute([':id' => $id]);
                return $stmt2->fetchAll() ?: [];
            } catch (Exception $e2) {
                return [];
            }
        }
    }

    /**
     * Esta función consulta el historial de ventas específico de una tienda
     */
    public function getHistorialByTienda(string $id_tienda): array {
        $id = trim($id_tienda);
        try {
            $sql = "SELECT v.id_venta, v.cantidad, v.precio_unitario, v.total, v.fecha_venta, v.notas,
                           COALESCE(b.titulo, v.id_titulo) AS titulo, 
                           COALESCE(b.tipo, 'General') AS tipo
                    FROM {$this->table} v
                    LEFT JOIN titulos b ON v.id_titulo COLLATE utf8mb4_unicode_ci = b.id_titulo COLLATE utf8mb4_unicode_ci
                    WHERE v.id_tienda COLLATE utf8mb4_unicode_ci = :id COLLATE utf8mb4_unicode_ci
                    ORDER BY v.fecha_venta DESC";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $id]);
            $res = $stmt->fetchAll();
            if (!empty($res)) {
                return $res;
            }

            // Consulta de respaldo directa
            $stmt2 = $this->db->prepare("SELECT * FROM {$this->table} WHERE id_tienda COLLATE utf8mb4_unicode_ci = :id COLLATE utf8mb4_unicode_ci ORDER BY id_venta DESC");
            $stmt2->execute([':id' => $id]);
            return $stmt2->fetchAll() ?: [];
        } catch (Exception $e) {
            try {
                $stmt2 = $this->db->prepare("SELECT * FROM {$this->table} WHERE id_tienda COLLATE utf8mb4_unicode_ci = :id COLLATE utf8mb4_unicode_ci ORDER BY id_venta DESC");
                $stmt2->execute([':id' => $id]);
                return $stmt2->fetchAll() ?: [];
            } catch (Exception $e2) {
                return [];
            }
        }
    }

    /**
     * Esta función obtiene las ventas más recientes registradas a nivel global
     */
    public function getRecientes(int $limit = 6): array {
        try {
            $safeLimit = (int)$limit;
            $sql = "SELECT v.id_venta, v.cantidad, v.precio_unitario, v.total, v.fecha_venta, v.notas,
                           COALESCE(t.nombre_tienda, v.id_tienda) AS nombre_tienda, 
                           COALESCE(b.titulo, v.id_titulo) AS titulo
                    FROM {$this->table} v
                    LEFT JOIN tiendas t ON v.id_tienda COLLATE utf8mb4_unicode_ci = t.id_tienda COLLATE utf8mb4_unicode_ci
                    LEFT JOIN titulos b ON v.id_titulo COLLATE utf8mb4_unicode_ci = b.id_titulo COLLATE utf8mb4_unicode_ci
                    ORDER BY v.fecha_venta DESC
                    LIMIT {$safeLimit}";

            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll() ?: [];
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * Esta función cuenta cuántas transacciones de venta se han realizado
     */
    public function countTotalTransacciones(): int {
        try {
            $sql = "SELECT COUNT(*) FROM {$this->table}";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            return (int)$stmt->fetchColumn();
        } catch (Exception $e) {
            return 0;
        }
    }
}
