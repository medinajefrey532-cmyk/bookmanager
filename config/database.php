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
    // Estas líneas configuran las credenciales del servidor MySQL en InfinityFree
    private string $host = "sql112.infinityfree.com";
    private string $db_name = "if0_43518022_dblibreria";
    private string $username = "if0_43518022";
    private string $password = "CULBmV21Eido";
    private string $charset = "utf8mb4";
    private ?PDO $conn = null;

    /**
     * Esta función abre y devuelve la conexión PDO
     */
    public function getConnection(): ?PDO {
        // Esta condición reutiliza la conexión si ya está abierta
        if ($this->conn !== null) {
            return $this->conn;
        }

        try {
            // Esta línea define la cadena de conexión DSN
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=" . $this->charset;
            
            // Estas opciones activan el reporte de excepciones y sentencias preparadas nativas
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            // Esta línea crea la instancia de PDO con las credenciales
            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
            
            // Esta línea asegura que las tablas y el historial de ventas existan
            $this->initSchemaIfEmpty();

        } catch (PDOException $e) {
            // Esta línea muestra un mensaje limpio en caso de fallo
            die("<div style='font-family: system-ui, sans-serif; padding: 30px; max-width: 600px; margin: 60px auto; border-radius: 12px; background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239;'>
                    <h3 style='margin: 0 0 10px 0;'>Error de Conexión</h3>
                    <p style='margin: 0;'>" . htmlspecialchars($e->getMessage()) . "</p>
                 </div>");
        }

        // Esta línea devuelve la conexión activa
        return $this->conn;
    }

    /**
     * Esta función crea las tablas si no existen para garantizar que el sistema funcione siempre
     */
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
                  `notas` TEXT DEFAULT NULL,
                  CONSTRAINT `fk_tit_pub` FOREIGN KEY (`id_pub`) REFERENCES `publicadores` (`id_pub`) ON UPDATE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");

            // 4. INNOVACIÓN: Tabla de Historial de Ventas (Transacciones individuales)
            $this->conn->exec("
                CREATE TABLE IF NOT EXISTS `ventas` (
                  `id_venta` INT AUTO_INCREMENT PRIMARY KEY,
                  `id_tienda` VARCHAR(10) NOT NULL,
                  `id_titulo` VARCHAR(10) NOT NULL,
                  `cantidad` INT NOT NULL DEFAULT 1,
                  `precio_unitario` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                  `total` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                  `fecha_venta` DATETIME DEFAULT CURRENT_TIMESTAMP,
                  `notas` VARCHAR(255) DEFAULT NULL,
                  CONSTRAINT `fk_vnt_tnd` FOREIGN KEY (`id_tienda`) REFERENCES `tiendas` (`id_tienda`) ON UPDATE CASCADE ON DELETE CASCADE,
                  CONSTRAINT `fk_vnt_tit` FOREIGN KEY (`id_titulo`) REFERENCES `titulos` (`id_titulo`) ON UPDATE CASCADE ON DELETE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");

            // Insertar datos iniciales si 'ventas' está vacía
            $chk = $this->conn->query("SELECT COUNT(*) FROM `ventas`");
            if ((int)$chk->fetchColumn() === 0) {
                // Estas líneas insertan transacciones de ejemplo para el historial
                $this->conn->exec("
                    INSERT INTO `ventas` (`id_tienda`, `id_titulo`, `cantidad`, `precio_unitario`, `total`, `fecha_venta`, `notas`) VALUES
                    ('TND01', 'LIB001', 5, 850.00, 4250.00, NOW() - INTERVAL 5 DAY, 'Venta sucursal Lincoln'),
                    ('TND02', 'LIB002', 8, 550.00, 4400.00, NOW() - INTERVAL 4 DAY, 'Pedido escolar Santiago'),
                    ('TND03', 'LIB003', 12, 1200.00, 14400.00, NOW() - INTERVAL 3 DAY, 'Adquisición facultativa UASD'),
                    ('TND01', 'LIB005', 20, 450.00, 9000.00, NOW() - INTERVAL 2 DAY, 'Feria de literatura infantil'),
                    ('TND04', 'LIB004', 6, 1100.00, 6600.00, NOW() - INTERVAL 1 DAY, 'Venta corporativa este');
                ");
            }

        } catch (Exception $e) {
            // Silencioso para garantizar ejecución fluida
        }
    }
}
