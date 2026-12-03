<?php
/**
 * ============================================================================
 * MODELO: Venta.php (Órdenes y Detalle de Ventas)
 * ============================================================================
 * Opera sobre las tablas oficiales 'ventas' (id_tienda, num_orden, fecha)
 * y 'detalle_venta' (id_tienda, num_orden, id_titulo, cantidad, descuento).
 */

class Venta {
    private ?PDO $db = null;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Registra una nueva venta creando la orden en 'ventas', la línea en 'detalle_venta'
     * y sumando la cantidad al acumulador 'total_ventas' del libro en 'titulos'.
     */
    public function registrar(string $id_tienda, string $id_titulo, int $cantidad, int $descuento = 0, ?string $num_orden = null): bool {
        if ($cantidad <= 0) {
            return false;
        }

        try {
            $orden = $num_orden ? substr(trim($num_orden), 0, 18) : ('ORD-' . date('ymdHis'));
            $descuento = max(0, min(100, $descuento));

            // 1. Insertar cabecera de orden en 'ventas'
            $stmtCab = $this->db->prepare("INSERT INTO ventas (id_tienda, num_orden, fecha) VALUES (:tnd, :ord, NOW())");
            $stmtCab->execute([':tnd' => $id_tienda, ':ord' => $orden]);

            // 2. Insertar detalle en 'detalle_venta'
            $stmtDet = $this->db->prepare("
                INSERT INTO detalle_venta (id_tienda, num_orden, id_titulo, cantidad, descuento)
                VALUES (:tnd, :ord, :tit, :cant, :desc)
            ");
            $stmtDet->execute([
                ':tnd'  => $id_tienda,
                ':ord'  => $orden,
                ':tit'  => $id_titulo,
                ':cant' => $cantidad,
                ':desc' => $descuento
            ]);

            // 3. Actualizar acumulador total_ventas en 'titulos'
            $stmtUpd = $this->db->prepare("
                UPDATE titulos 
                SET total_ventas = COALESCE(total_ventas, 0) + :cant 
                WHERE id_titulo = :tit
            ");
            $stmtUpd->execute([':cant' => $cantidad, ':tit' => $id_titulo]);

            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Elimina una línea de venta de 'detalle_venta' por su clave compuesta
     * y deduce la cantidad de 'titulos.total_ventas'.
     */
    public function delete(string $id_tienda, string $num_orden, string $id_titulo): bool {
        try {
            $stmt = $this->db->prepare("
                SELECT cantidad FROM detalle_venta 
                WHERE id_tienda = :tnd AND num_orden = :ord AND id_titulo = :tit 
                LIMIT 1
            ");
            $stmt->execute([':tnd' => $id_tienda, ':ord' => $num_orden, ':tit' => $id_titulo]);
            $row = $stmt->fetch();

            if (!$row) {
                return false;
            }

            $cantidad = (int)$row['cantidad'];

            $del = $this->db->prepare("
                DELETE FROM detalle_venta 
                WHERE id_tienda = :tnd AND num_orden = :ord AND id_titulo = :tit 
                LIMIT 1
            ");
            $del->execute([':tnd' => $id_tienda, ':ord' => $num_orden, ':tit' => $id_titulo]);

            // Si la orden ya no tiene líneas en detalle_venta, eliminar la cabecera de ventas
            $chk = $this->db->prepare("SELECT COUNT(*) FROM detalle_venta WHERE id_tienda = :tnd AND num_orden = :ord");
            $chk->execute([':tnd' => $id_tienda, ':ord' => $num_orden]);
            if ((int)$chk->fetchColumn() === 0) {
                $this->db->prepare("DELETE FROM ventas WHERE id_tienda = :tnd AND num_orden = :ord LIMIT 1")
                         ->execute([':tnd' => $id_tienda, ':ord' => $num_orden]);
            }

            // Descontar del acumulador del libro
            $this->db->prepare("
                UPDATE titulos 
                SET total_ventas = GREATEST(0, COALESCE(total_ventas, 0) - :cant) 
                WHERE id_titulo = :tit
            ")->execute([':cant' => $cantidad, ':tit' => $id_titulo]);

            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Historial de ventas de un libro específico (detalle_venta + ventas + tiendas + titulos)
     */
    public function getHistorialByTitulo(string $id_titulo): array {
        $sql = "SELECT dv.id_tienda, dv.num_orden, dv.id_titulo, dv.cantidad, dv.descuento,
                       v.fecha AS fecha_venta,
                       COALESCE(b.precio, 0) AS precio_unitario,
                       (dv.cantidad * COALESCE(b.precio, 0) * (1 - (dv.descuento / 100))) AS total,
                       COALESCE(t.nombre_tienda, dv.id_tienda) AS nombre_tienda,
                       COALESCE(t.ciudad, '') AS ciudad
                FROM detalle_venta dv
                INNER JOIN ventas v 
                    ON dv.id_tienda COLLATE utf8mb4_unicode_ci = v.id_tienda COLLATE utf8mb4_unicode_ci
                   AND dv.num_orden COLLATE utf8mb4_unicode_ci = v.num_orden COLLATE utf8mb4_unicode_ci
                LEFT JOIN tiendas t 
                    ON dv.id_tienda COLLATE utf8mb4_unicode_ci = t.id_tienda COLLATE utf8mb4_unicode_ci
                LEFT JOIN titulos b 
                    ON dv.id_titulo COLLATE utf8mb4_unicode_ci = b.id_titulo COLLATE utf8mb4_unicode_ci
                WHERE dv.id_titulo COLLATE utf8mb4_unicode_ci = :id COLLATE utf8mb4_unicode_ci
                ORDER BY v.fecha DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => trim($id_titulo)]);
        return $stmt->fetchAll() ?: [];
    }

    /**
     * Historial de ventas de una tienda específica
     */
    public function getHistorialByTienda(string $id_tienda): array {
        $sql = "SELECT dv.id_tienda, dv.num_orden, dv.id_titulo, dv.cantidad, dv.descuento,
                       v.fecha AS fecha_venta,
                       COALESCE(b.precio, 0) AS precio_unitario,
                       (dv.cantidad * COALESCE(b.precio, 0) * (1 - (dv.descuento / 100))) AS total,
                       COALESCE(b.titulo, dv.id_titulo) AS titulo,
                       COALESCE(b.tipo, 'General') AS tipo
                FROM detalle_venta dv
                INNER JOIN ventas v 
                    ON dv.id_tienda COLLATE utf8mb4_unicode_ci = v.id_tienda COLLATE utf8mb4_unicode_ci
                   AND dv.num_orden COLLATE utf8mb4_unicode_ci = v.num_orden COLLATE utf8mb4_unicode_ci
                LEFT JOIN titulos b 
                    ON dv.id_titulo COLLATE utf8mb4_unicode_ci = b.id_titulo COLLATE utf8mb4_unicode_ci
                WHERE dv.id_tienda COLLATE utf8mb4_unicode_ci = :id COLLATE utf8mb4_unicode_ci
                ORDER BY v.fecha DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => trim($id_tienda)]);
        return $stmt->fetchAll() ?: [];
    }

    /**
     * Ventas más recientes a nivel global
     */
    public function getRecientes(int $limit = 15): array {
        $safeLimit = (int)$limit;
        $sql = "SELECT dv.id_tienda, dv.num_orden, dv.id_titulo, dv.cantidad, dv.descuento,
                       v.fecha AS fecha_venta,
                       COALESCE(b.precio, 0) AS precio_unitario,
                       (dv.cantidad * COALESCE(b.precio, 0) * (1 - (dv.descuento / 100))) AS total,
                       COALESCE(t.nombre_tienda, dv.id_tienda) AS nombre_tienda,
                       COALESCE(b.titulo, dv.id_titulo) AS titulo
                FROM detalle_venta dv
                INNER JOIN ventas v 
                    ON dv.id_tienda COLLATE utf8mb4_unicode_ci = v.id_tienda COLLATE utf8mb4_unicode_ci
                   AND dv.num_orden COLLATE utf8mb4_unicode_ci = v.num_orden COLLATE utf8mb4_unicode_ci
                LEFT JOIN tiendas t 
                    ON dv.id_tienda COLLATE utf8mb4_unicode_ci = t.id_tienda COLLATE utf8mb4_unicode_ci
                LEFT JOIN titulos b 
                    ON dv.id_titulo COLLATE utf8mb4_unicode_ci = b.id_titulo COLLATE utf8mb4_unicode_ci
                ORDER BY v.fecha DESC
                LIMIT {$safeLimit}";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll() ?: [];
    }

    /**
     * Conteo total de líneas de venta registradas
     */
    public function countTotalTransacciones(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM detalle_venta")->fetchColumn();
    }
}
