<?php
/**
 * Clase Database
 * Conexión segura PDO y auto-inicialización transparente de tablas.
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
            
            // Auto-inicialización silenciosa: si las tablas no existen, las crea automáticamente
            $this->initSchemaIfEmpty();

        } catch (PDOException $e) {
            die("<div style='font-family: system-ui, sans-serif; padding: 30px; max-width: 600px; margin: 60px auto; border-radius: 12px; background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239;'>
                    <h3 style='margin: 0 0 10px 0; font-size: 1.25rem;'>Error de Conexión</h3>
                    <p style='margin: 0; font-size: 0.95rem; color: #4c0519;'>" . htmlspecialchars($e->getMessage()) . "</p>
                 </div>");
        }

        return $this->conn;
    }

    private function initSchemaIfEmpty(): void {
        try {
            // Verificar si la tabla 'titulos' ya existe
            $check = $this->conn->query("SHOW TABLES LIKE 'titulos'");
            if ($check->rowCount() === 0) {
                // Crear tablas e insertar datos iniciales
                $sql = "
                CREATE TABLE IF NOT EXISTS `publicadores` (
                  `id_pub` VARCHAR(10) NOT NULL PRIMARY KEY,
                  `nombre_pub` VARCHAR(100) NOT NULL,
                  `ciudad` VARCHAR(50) DEFAULT NULL,
                  `estado` VARCHAR(50) DEFAULT NULL,
                  `pais` VARCHAR(50) DEFAULT 'República Dominicana'
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

                INSERT IGNORE INTO `publicadores` (`id_pub`, `nombre_pub`, `ciudad`, `estado`, `pais`) VALUES
                ('PUB01', 'Editorial Santillana', 'Santo Domingo', 'Distrito Nacional', 'República Dominicana'),
                ('PUB02', 'Planeta Libros', 'Santiago', 'Santiago', 'República Dominicana'),
                ('PUB03', 'Penguin Random House', 'Santo Domingo', 'Distrito Nacional', 'República Dominicana'),
                ('PUB04', 'Editorial Panamericana', 'Bogotá', 'Cundinamarca', 'Colombia'),
                ('PUB05', 'Fondo de Cultura Económica', 'Ciudad de México', 'CDMX', 'México');

                CREATE TABLE IF NOT EXISTS `tiendas` (
                  `id_tienda` VARCHAR(10) NOT NULL PRIMARY KEY,
                  `nombre_tienda` VARCHAR(100) NOT NULL,
                  `direccion` VARCHAR(150) DEFAULT NULL,
                  `ciudad` VARCHAR(50) DEFAULT NULL,
                  `estado` VARCHAR(50) DEFAULT NULL,
                  `codigo_postal` VARCHAR(15) DEFAULT NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

                INSERT IGNORE INTO `tiendas` (`id_tienda`, `nombre_tienda`, `direccion`, `ciudad`, `estado`, `codigo_postal`) VALUES
                ('TND01', 'Librería Cuesta Santo Domingo', 'Av. 27 de Febrero esq. Abraham Lincoln', 'Santo Domingo', 'Distrito Nacional', '10101'),
                ('TND02', 'Librería Dominicana Santiago', 'Calle del Sol #45', 'Santiago', 'Santiago', '51000'),
                ('TND03', 'Librería Universitaria UASD', 'Av. Alma Máter', 'Santo Domingo', 'Distrito Nacional', '10105'),
                ('TND04', 'Librería La Sirena Este', 'Carretera Mella km 8', 'Santo Domingo Este', 'Santo Domingo', '11501'),
                ('TND05', 'Librería Colonial', 'Calle El Conde #102', 'Santo Domingo', 'Distrito Nacional', '10210');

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

                INSERT IGNORE INTO `titulos` (`id_titulo`, `titulo`, `tipo`, `id_pub`, `precio`, `avance`, `regalias`, `ventas_anuales`, `fecha_pub`, `notas`) VALUES
                ('LIB001', 'Cien Años de Soledad', 'Novela', 'PUB02', 850.00, 5000.00, 15, 1240, '1967-05-30', 'Obra cumbre del realismo mágico por Gabriel García Márquez.'),
                ('LIB002', 'La Mañosa', 'Novela', 'PUB01', 550.00, 1500.00, 10, 890, '1936-08-15', 'Novela dominicana clásica de Juan Bosch.'),
                ('LIB003', 'Programación Orientada a Objetos en PHP 8', 'Tecnología', 'PUB03', 1200.00, 3000.00, 18, 450, '2023-03-10', 'Guía completa sobre diseño de software y POO moderna.'),
                ('LIB004', 'Bases de Datos Relacionales y SQL Avanzado', 'Tecnología', 'PUB04', 1100.00, 2500.00, 12, 620, '2022-11-20', 'Teoría y práctica de MySQL, normalización y optimización.'),
                ('LIB005', 'El Principito', 'Fábula', 'PUB05', 450.00, 1000.00, 10, 2100, '1943-04-06', 'Clásico universal de Antoine de Saint-Exupéry.'),
                ('LIB006', 'Over', 'Novela', 'PUB01', 480.00, 1200.00, 10, 340, '1939-01-01', 'Relato realista de Ramón Marrero Aristy.');
                ";
                $this->conn->exec($sql);
            }
        } catch (Exception $e) {
            // Silencioso para no interrumpir
        }
    }
}
