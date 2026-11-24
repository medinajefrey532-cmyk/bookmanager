<?php
/**
 * ============================================================================
 * CONEXIÓN Y ESTRUCTURA DE BASE DE DATOS (config/database.php)
 * ============================================================================
 * Conexión PDO segura con auto-mantenimiento de todas las tablas e historiales.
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
            
            // Garantiza que todas las tablas y datos entrelazados existan
            $this->ensureAllTablesAndHistory();

        } catch (PDOException $e) {
            die("<div style='font-family: system-ui, sans-serif; padding: 30px; max-width: 600px; margin: 60px auto; border-radius: 12px; background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239;'>
                    <h3 style='margin: 0 0 10px 0;'>Error de Conexión</h3>
                    <p style='margin: 0;'>" . htmlspecialchars($e->getMessage()) . "</p>
                 </div>");
        }

        return $this->conn;
    }

    /**
     * Esta función asegura que todas las tablas existan y que el historial esté 100% entrelazado
     */
    public function ensureAllTablesAndHistory(): void {
        try {
            // 1. Tabla de Publicadores (Editoriales)
            $this->conn->exec("
                CREATE TABLE IF NOT EXISTS `publicadores` (
                  `id_pub` VARCHAR(10) NOT NULL PRIMARY KEY,
                  `nombre_pub` VARCHAR(100) NOT NULL,
                  `ciudad` VARCHAR(50) DEFAULT NULL,
                  `estado` VARCHAR(50) DEFAULT NULL,
                  `pais` VARCHAR(50) DEFAULT 'República Dominicana'
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");

            // Insertar publicadores base si no existen
            $chkPub = $this->conn->query("SELECT COUNT(*) FROM `publicadores`");
            if ((int)$chkPub->fetchColumn() === 0) {
                $this->conn->exec("
                    INSERT IGNORE INTO `publicadores` (`id_pub`, `nombre_pub`, `ciudad`, `estado`, `pais`) VALUES
                    ('PUB01', 'Editorial Santillana', 'Santo Domingo', 'Distrito Nacional', 'República Dominicana'),
                    ('PUB02', 'Planeta Libros', 'Santiago', 'Santiago', 'República Dominicana'),
                    ('PUB03', 'Penguin Random House', 'Santo Domingo', 'Distrito Nacional', 'República Dominicana'),
                    ('PUB04', 'Editorial Panamericana', 'Bogotá', 'Cundinamarca', 'Colombia'),
                    ('PUB05', 'Fondo de Cultura Económica', 'Ciudad de México', 'CDMX', 'México');
                ");
            }

            // 2. Tabla de Tiendas (Sucursales)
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

            // Insertar tiendas base si no existen
            $chkTnd = $this->conn->query("SELECT COUNT(*) FROM `tiendas`");
            if ((int)$chkTnd->fetchColumn() === 0) {
                $this->conn->exec("
                    INSERT IGNORE INTO `tiendas` (`id_tienda`, `nombre_tienda`, `direccion`, `ciudad`, `estado`, `codigo_postal`) VALUES
                    ('TND01', 'Librería Cuesta Santo Domingo', 'Av. 27 de Febrero esq. Abraham Lincoln', 'Santo Domingo', 'Distrito Nacional', '10101'),
                    ('TND02', 'Librería Dominicana Santiago', 'Calle del Sol #45', 'Santiago', 'Santiago', '51000'),
                    ('TND03', 'Librería Universitaria UASD', 'Av. Alma Máter', 'Santo Domingo', 'Distrito Nacional', '10105'),
                    ('TND04', 'Librería La Sirena Este', 'Carretera Mella km 8', 'Santo Domingo Este', 'Santo Domingo', '11501'),
                    ('TND05', 'Librería Colonial', 'Calle El Conde #102', 'Santo Domingo', 'Distrito Nacional', '10210');
                ");
            }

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

            // Insertar libros base si no existen
            $chkTit = $this->conn->query("SELECT COUNT(*) FROM `titulos`");
            if ((int)$chkTit->fetchColumn() === 0) {
                $this->conn->exec("
                    INSERT IGNORE INTO `titulos` (`id_titulo`, `titulo`, `tipo`, `id_pub`, `precio`, `avance`, `regalias`, `ventas_anuales`, `fecha_pub`, `notas`) VALUES
                    ('LIB001', 'Cien Años de Soledad', 'Novela', 'PUB02', 850.00, 5000.00, 15, 1240, '1967-05-30', 'Obra cumbre del realismo mágico por Gabriel García Márquez.'),
                    ('LIB002', 'La Mañosa', 'Novela', 'PUB01', 550.00, 1500.00, 10, 890, '1936-08-15', 'Novela dominicana clásica de Juan Bosch.'),
                    ('LIB003', 'Programación Orientada a Objetos en PHP 8', 'Tecnología', 'PUB03', 1200.00, 3000.00, 18, 450, '2023-03-10', 'Guía completa sobre diseño de software y POO moderna.'),
                    ('LIB004', 'Bases de Datos Relacionales y SQL Avanzado', 'Tecnología', 'PUB04', 1100.00, 2500.00, 12, 620, '2022-11-20', 'Teoría y práctica de MySQL, normalización y optimización.'),
                    ('LIB005', 'El Principito', 'Fábula', 'PUB05', 450.00, 1000.00, 10, 2100, '1943-04-06', 'Clásico universal de Antoine de Saint-Exupéry.'),
                    ('LIB006', 'Over', 'Novela', 'PUB01', 480.00, 1200.00, 10, 340, '1939-01-01', 'Relato realista de Ramón Marrero Aristy.');
                ");
            }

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
                  `notas` VARCHAR(255) DEFAULT NULL,
                  INDEX (`id_tienda`),
                  INDEX (`id_titulo`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");

            // Verificar si 'ventas' está vacía o tiene pocos registros para garantizar historial base
            $chkVnt = $this->conn->query("SELECT COUNT(*) FROM `ventas`");
            if ((int)$chkVnt->fetchColumn() < 6) {
                // Insertamos historial entrelazado inicial
                $this->conn->exec("
                    INSERT INTO `ventas` (`id_tienda`, `id_titulo`, `cantidad`, `precio_unitario`, `total`, `fecha_venta`, `notas`) VALUES
                    ('TND01', 'LIB001', 25, 850.00, 21250.00, NOW() - INTERVAL 12 DAY, 'Lote inicial distribución Cuesta Lincoln'),
                    ('TND02', 'LIB001', 15, 850.00, 12750.00, NOW() - INTERVAL 10 DAY, 'Venta en feria de Santiago'),
                    ('TND02', 'LIB002', 30, 550.00, 16500.00, NOW() - INTERVAL 9 DAY, 'Pedido colegios del Cibao'),
                    ('TND03', 'LIB003', 40, 1200.00, 48000.00, NOW() - INTERVAL 8 DAY, 'Adquisición Facultad de Ciencias UASD'),
                    ('TND04', 'LIB004', 20, 1100.00, 22000.00, NOW() - INTERVAL 7 DAY, 'Venta corporativa zona este'),
                    ('TND05', 'LIB005', 50, 450.00, 22500.00, NOW() - INTERVAL 5 DAY, 'Venta especial Zona Colonial'),
                    ('TND01', 'LIB005', 35, 450.00, 15750.00, NOW() - INTERVAL 4 DAY, 'Festival de literatura juvenil'),
                    ('TND05', 'LIB006', 15, 480.00, 7200.00, NOW() - INTERVAL 3 DAY, 'Exhibición histórica El Conde'),
                    ('TND04', 'LIB002', 18, 550.00, 9900.00, NOW() - INTERVAL 2 DAY, 'Reposición sucursal San Isidro'),
                    ('TND03', 'LIB004', 10, 1100.00, 11000.00, NOW() - INTERVAL 1 DAY, 'Taller de MySQL avanzado');
                ");
            }

            // 5. GARANTÍA DE ENTRELAZADO COMPLETO:
            // Asegurar que CADA libro existente en el catálogo tenga al menos una venta registrada en el historial
            $sinVentasLibros = $this->conn->query("
                SELECT t.id_titulo, t.precio, t.ventas_anuales 
                FROM `titulos` t 
                WHERE t.id_titulo NOT IN (SELECT DISTINCT id_titulo FROM `ventas`)
            ")->fetchAll();

            if (!empty($sinVentasLibros)) {
                $primerTienda = $this->conn->query("SELECT id_tienda FROM `tiendas` LIMIT 1")->fetchColumn() ?: 'TND01';
                $vntIns = $this->conn->prepare("
                    INSERT INTO `ventas` (`id_tienda`, `id_titulo`, `cantidad`, `precio_unitario`, `total`, `fecha_venta`, `notas`)
                    VALUES (:id_tienda, :id_titulo, :cant, :precio, :total, NOW(), 'Distribución y ventas iniciales de catálogo')
                ");
                foreach ($sinVentasLibros as $rowLib) {
                    $cant = max((int)$rowLib['ventas_anuales'], 15);
                    $precio = (float)$rowLib['precio'];
                    $vntIns->execute([
                        ':id_tienda' => $primerTienda,
                        ':id_titulo' => $rowLib['id_titulo'],
                        ':cant'      => $cant,
                        ':precio'    => $precio,
                        ':total'     => $cant * $precio
                    ]);
                    if ((int)$rowLib['ventas_anuales'] === 0) {
                        $this->conn->exec("UPDATE `titulos` SET ventas_anuales = {$cant} WHERE id_titulo = " . $this->conn->quote($rowLib['id_titulo']));
                    }
                }
            }

            // Asegurar que CADA tienda existente tenga al menos una venta registrada en el historial
            $sinVentasTiendas = $this->conn->query("
                SELECT s.id_tienda 
                FROM `tiendas` s 
                WHERE s.id_tienda NOT IN (SELECT DISTINCT id_tienda FROM `ventas`)
            ")->fetchAll();

            if (!empty($sinVentasTiendas)) {
                $primerLibro = $this->conn->query("SELECT id_titulo, precio FROM `titulos` LIMIT 1")->fetch();
                if ($primerLibro) {
                    $vntInsT = $this->conn->prepare("
                        INSERT INTO `ventas` (`id_tienda`, `id_titulo`, `cantidad`, `precio_unitario`, `total`, `fecha_venta`, `notas`)
                        VALUES (:id_tienda, :id_titulo, 12, :precio, :total, NOW(), 'Lote inicial apertura de sucursal')
                    ");
                    foreach ($sinVentasTiendas as $rowTnd) {
                        $vntInsT->execute([
                            ':id_tienda' => $rowTnd['id_tienda'],
                            ':id_titulo' => $primerLibro['id_titulo'],
                            ':precio'    => (float)$primerLibro['precio'],
                            ':total'     => 12 * (float)$primerLibro['precio']
                        ]);
                    }
                }
            }

        } catch (Exception $e) {
            // Si hay error en desarrollo, registrarlo
            error_log("Error inicializando esquema: " . $e->getMessage());
        }
    }
}
