<?php
/**
 * ============================================================================
 * CONEXIÓN Y ESTRUCTURA DE BASE DE DATOS (config/database.php)
 * ============================================================================
 * Esta clase administra la conexión a MySQL usando PDO.
 * Auto-inicializa silenciosamente las tablas 'publicadores', 'tiendas', 'titulos'
 * y la tabla de 'ventas' (historial de transacciones).
 */

class Database {
    private string $host = "sql112.infinityfree.com";
    private string $db_name = "if0_43518022_dblibreria";
    private string $username = "if0_43518022";
    private string $password = "CULBmV21Eido";
    private string $charset = "utf8mb4";
    private ?PDO $conn = null;

    public function getConnection(): ?PDO {
        if ($this->conn !== null) {
            return $this->conn;
        }

        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=" . $this->charset;
            
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
            
            $this->initSchemaIfEmpty();

        } catch (PDOException $e) {
            die("<div style='font-family: system-ui, sans-serif; padding: 30px; max-width: 600px; margin: 60px auto; border-radius: 12px; background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239;'>
                    <h3 style='margin: 0 0 10px 0;'>Error de Conexión</h3>
                    <p style='margin: 0;'>" . htmlspecialchars($e->getMessage()) . "</p>
                 </div>");
        }

        return $this->conn;
    }

    private function initSchemaIfEmpty(): void {
        try {
            // 1. Tabla de Publicadores
            $this->conn->exec("
                CREATE TABLE IF NOT EXISTS `publicadores` (
                  `id_pub` VARCHAR(10) NOT NULL PRIMARY KEY,
                  `nombre_pub` VARCHAR(100) NOT NULL,
                  `ciudad` VARCHAR(50) DEFAULT NULL,
                  `estado` VARCHAR(50) DEFAULT NULL,
                  `pais` VARCHAR(50) DEFAULT 'República Dominicana'
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");

            // 2. Tabla de Tiendas
            $this->conn->exec("
                CREATE TABLE IF NOT EXISTS `tiendas` (
                  `id_tienda` VARCHAR(10) NOT NULL PRIMARY KEY,
                  `nombre_tienda` VARCHAR(100) NOT NULL,
                  `direccion` VARCHAR(150) DEFAULT NULL,
                  `ciudad` VARCHAR(50) DEFAULT NULL,
                  `estado` VARCHAR(50) DEFAULT NULL,
                  `codigo_postal` VARCHAR(15) DEFAULT NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");

            // 3. Tabla de Títulos (Libros)
            $this->conn->exec("
                CREATE TABLE IF NOT EXISTS `titulos` (
                  `id_titulo` VARCHAR(10) NOT NULL PRIMARY KEY,
                  `titulo` VARCHAR(150) NOT NULL,
                  `tipo` VARCHAR(50) NOT NULL,
                  `id_pub` VARCHAR(10) NOT NULL,
                  `precio` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                  `avance` DECIMAL(10,2) DEFAULT 0.00,
                  `regalias` INT DEFAULT 0,
                  `ventas_anuales` INT DEFAULT 0,
                  `fecha_pub` DATE DEFAULT NULL,
                  `notas` TEXT DEFAULT NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");

            // 4. Tabla de Historial de Ventas (Transacciones individuales)
            $this->conn->exec("
                CREATE TABLE IF NOT EXISTS `ventas` (
                  `id_venta` INT AUTO_INCREMENT PRIMARY KEY,
                  `id_tienda` VARCHAR(10) NOT NULL,
                  `id_titulo` VARCHAR(10) NOT NULL,
                  `cantidad` INT NOT NULL DEFAULT 1,
                  `precio_unitario` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                  `total` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                  `fecha_venta` DATETIME DEFAULT CURRENT_TIMESTAMP,
                  `notas` VARCHAR(255) DEFAULT NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");

            // Insertar datos iniciales si 'ventas' está vacía
            $chk = $this->conn->query("SELECT COUNT(*) FROM `ventas`");
            if ((int)$chk->fetchColumn() === 0) {
                $this->conn->exec("
                    INSERT INTO `ventas` (`id_tienda`, `id_titulo`, `cantidad`, `precio_unitario`, `total`, `fecha_venta`, `notas`) VALUES
                    ('TND01', 'LIB001', 5, 850.00, 4250.00, NOW(), 'Venta sucursal Lincoln'),
                    ('TND02', 'LIB002', 8, 550.00, 4400.00, NOW(), 'Pedido escolar Santiago'),
                    ('TND03', 'LIB003', 12, 1200.00, 14400.00, NOW(), 'Adquisición facultativa UASD');
                ");
            }

        } catch (Exception $e) {
            // Silencioso
        }
    }
}
