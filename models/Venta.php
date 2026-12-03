<?php
/**
 * ============================================================================
 * MODELO: Venta.php (Órdenes y Detalle de Ventas)
 * ============================================================================
 * @author Jefrey Encarnación - Matrícula: 100687695
 * Administra el registro, consulta y eliminación de transacciones sobre las
 * tablas 'ventas' (id_tienda, num_orden, fecha) y 'detalle_venta'
 * (id_tienda, num_orden, id_titulo, cantidad, descuento).
 */

class Venta {
    // Esta propiedad almacena la conexión PDO hacia MySQL
    private ?PDO $db = null;

    /**
     * Este constructor inicializa el modelo con la conexión activa
     */
    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Este método registra una nueva orden en 'ventas', su línea en 'detalle_venta'
     * y suma la cantidad vendida al acumulador 'total_ventas' del libro.
     */
    public function registrar(string $id_tienda, string $id_titulo, int $cantidad, int $descuento = 0, ?string $num_orden = null): bool {
        // Esta validación evita procesar cantidades nulas o negativas
        if ($cantidad <= 0) {
            return false;
        }

        try {
            // Esta línea genera un número de orden único si no se recibió uno explícito
            $orden = $num_orden ? substr(trim($num_orden), 0, 18) : ('ORD-' . date('ymdHis'));
            // Esta línea limita el porcentaje de descuento entre 0 y 100
            $descuento = max(0, min(100, $descuento));

            // Esta sentencia inserta la cabecera de la orden en la tabla ventas
            $stmtCab = $this->db->prepare("INSERT INTO ventas (id_tienda, num_orden, fecha) VALUES (:tnd, :ord, NOW())");
            $stmtCab->execute([':tnd' => $id_tienda, ':ord' => $orden]);

            // Esta sentencia inserta el detalle del libro vendido en detalle_venta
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

            // Esta sentencia actualiza el acumulador total_ventas en la tabla titulos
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
     * Este método elimina una línea de venta por su clave compuesta y descuenta
     * las unidades del acumulador del libro correspondiente.
     */
    public function delete(string $id_tienda, string $num_orden, string $id_titulo): bool {
        try {
            // Esta consulta obtiene la cantidad de ejemplares antes de eliminar la línea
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

            // Esta sentencia elimina el registro de detalle_venta
            $del = $this->db->prepare("
                DELETE FROM detalle_venta 
                WHERE id_tienda = :tnd AND num_orden = :ord AND id_titulo = :tit 
                LIMIT 1
            ");
            $del->execute([':tnd' => $id_tienda, ':ord' => $num_orden, ':tit' => $id_titulo]);

            // Este bloque elimina la cabecera en ventas si la orden quedó sin líneas de detalle
            $chk = $this->db->prepare("SELECT COUNT(*) FROM detalle_venta WHERE id_tienda = :tnd AND num_orden = :ord");
            $chk->execute([':tnd' => $id_tienda, ':ord' => $num_orden]);
            if ((int)$chk->fetchColumn() === 0) {
                $this->db->prepare("DELETE FROM ventas WHERE id_tienda = :tnd AND num_orden = :ord LIMIT 1")
                         ->execute([':tnd' => $id_tienda, ':ord' => $num_orden]);
            }

            // Esta sentencia resta las unidades eliminadas al acumulador del libro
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
     * Este método consulta el historial de ventas de un libro específico
     */
    public function getHistorialByTitulo(string $id_titulo): array {
        // Esta consulta une detalle_venta, ventas, tiendas y titulos calculando el total neto con descuento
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
     * Este método consulta el historial de ventas de una sucursal específica
     */
    public function getHistorialByTienda(string $id_tienda): array {
        // Esta consulta une detalle_venta con ventas y titulos filtrando por id_tienda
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
     * Este método obtiene las transacciones de venta más recientes a nivel global
     */
    public function getRecientes(int $limit = 15): array {
        // Esta consulta recupera las últimas ventas uniendo detalle, orden, tienda y libro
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
                LIMIT :limit";

        $stmt = $this->db->prepare($sql);
        // Esta línea vincula el límite como entero mediante sentencia preparada
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll() ?: [];
    }

    /**
     * Este método cuenta el total de líneas de venta registradas en detalle_venta
     */
    public function countTotalTransacciones(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM detalle_venta")->fetchColumn();
    }
}
