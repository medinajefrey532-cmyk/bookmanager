<?php
/**
 * ============================================================================
 * CONEXIÓN Y ESTRUCTURA DE BASE DE DATOS (config/database.php)
 * ============================================================================
 * Conexión PDO segura con migración automática al esquema oficial de 11 tablas
 * proporcionado en database/dblibreria.sql (autores, biografias, derechos,
 * descuento, detalle_venta, fotografias, publicadores, tiendas, titulo_autor,
 * titulos y ventas).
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

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_TIMEOUT            => 5,
        ];

        // Intento 1: Conexión al servidor MySQL de producción (InfinityFree)
        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=" . $this->charset;
            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
            $this->conn->exec("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");
            $this->ensureOfficialSchema();
            return $this->conn;
        } catch (PDOException $e) {
            // Intento 2: Respaldo local (XAMPP / Laragon) si no hay acceso externo
            try {
                $dsnLocal = "mysql:host=127.0.0.1;dbname=dblibreria;charset=" . $this->charset;
                $this->conn = new PDO($dsnLocal, "root", "", $options);
                $this->conn->exec("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");
                $this->ensureOfficialSchema();
                return $this->conn;
            } catch (PDOException $eLocal) {
                die("<div style='font-family: system-ui, sans-serif; padding: 30px; max-width: 600px; margin: 60px auto; border-radius: 12px; background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239;'>
                        <h3 style='margin: 0 0 10px 0;'>Error de Conexión a Base de Datos</h3>
                        <p style='margin: 0 0 10px 0;'>No se pudo conectar a la base de datos remota (" . htmlspecialchars($this->host) . ") ni a la local (127.0.0.1).</p>
                        <small style='color: #64748b;'>" . htmlspecialchars($e->getMessage()) . "</small>
                     </div>");
            }
        }
    }

    /**
     * Verifica que la base de datos tenga exactamente las 11 tablas oficiales
     * del archivo proporcionado. Si no existen, ejecuta database/dblibreria.sql.
     */
    public function ensureOfficialSchema(): void {
        try {
            $hasDetalle = $this->conn->query("SHOW TABLES LIKE 'detalle_venta'")->fetchColumn();
            $hasAutores = $this->conn->query("SHOW TABLES LIKE 'autores'")->fetchColumn();
            $hasColTotalVentas = false;
            if ($this->conn->query("SHOW TABLES LIKE 'titulos'")->fetchColumn()) {
                $hasColTotalVentas = (bool)$this->conn->query("SHOW COLUMNS FROM `titulos` LIKE 'total_ventas'")->fetchColumn();
            }

            if ($hasDetalle && $hasAutores && $hasColTotalVentas) {
                return;
            }

            $sqlPath = __DIR__ . '/../database/dblibreria.sql';
            if (!file_exists($sqlPath)) {
                return;
            }

            $rawSql = file_get_contents($sqlPath);
            // Eliminar comentarios de línea (-- ...)
            $lines = preg_split('/\r?\n/', $rawSql);
            $cleanLines = [];
            foreach ($lines as $line) {
                $trimmed = ltrim($line);
                if ($trimmed === '' || strpos($trimmed, '--') === 0) {
                    continue;
                }
                $cleanLines[] = $line;
            }
            $cleanSql = implode("\n", $cleanLines);
            $statements = preg_split('/;\s*(\n|$)/', $cleanSql);

            foreach ($statements as $stmt) {
                $stmt = trim($stmt);
                if ($stmt !== '') {
                    $this->conn->exec($stmt);
                }
            }
        } catch (Exception $e) {
            error_log("Error inicializando esquema oficial: " . $e->getMessage());
        }
    }
}
