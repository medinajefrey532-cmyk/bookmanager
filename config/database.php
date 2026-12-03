<?php
/**
 * ============================================================================
 * CONEXIÓN Y ESTRUCTURA DE BASE DE DATOS (config/database.php)
 * ============================================================================
 * @author Jefrey Encarnación - Matrícula: 100687695
 * Gestiona la conexión PDO con MySQL y verifica la integridad del esquema
 * oficial de 11 tablas definido en database/dblibreria.sql.
 */

class Database {
    // Estas propiedades almacenan las credenciales de conexión al servidor MySQL remoto
    private string $host = "sql112.infinityfree.com";
    private string $db_name = "if0_43518022_dblibreria";
    private string $username = "if0_43518022";
    private string $password = "CULBmV21Eido";
    private string $charset = "utf8mb4";
    private ?PDO $conn = null;

    /**
     * Este método retorna la instancia de conexión PDO activa hacia MySQL
     */
    public function getConnection(): ?PDO {
        // Esta condición reutiliza la conexión si ya fue abierta previamente
        if ($this->conn !== null) {
            return $this->conn;
        }

        // Este arreglo configura el manejo de excepciones, modo asociativo y tiempo de espera
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_TIMEOUT            => 5,
        ];

        // Este bloque intenta establecer la conexión principal con el servidor remoto en la nube
        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=" . $this->charset;
            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
            // Esta línea unifica el juego de caracteres y cotejamiento de la sesión
            $this->conn->exec("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");
            // Esta línea verifica que todas las tablas oficiales existan en el servidor
            $this->ensureOfficialSchema();
            return $this->conn;
        } catch (PDOException $e) {
            // Este bloque intenta una conexión de respaldo en servidor local si el acceso externo falla
            try {
                $dsnLocal = "mysql:host=127.0.0.1;dbname=dblibreria;charset=" . $this->charset;
                $this->conn = new PDO($dsnLocal, "root", "", $options);
                $this->conn->exec("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");
                $this->ensureOfficialSchema();
                return $this->conn;
            } catch (PDOException $eLocal) {
                // Esta línea detiene la ejecución mostrando un mensaje si fallan ambas conexiones
                die("<div style='font-family: system-ui, sans-serif; padding: 30px; max-width: 600px; margin: 60px auto; border-radius: 12px; background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239;'>
                        <h3 style='margin: 0 0 10px 0;'>Error de Conexión a Base de Datos</h3>
                        <p style='margin: 0 0 10px 0;'>No se pudo conectar a la base de datos remota (" . htmlspecialchars($this->host) . ") ni a la local (127.0.0.1).</p>
                        <small style='color: #64748b;'>" . htmlspecialchars($e->getMessage()) . "</small>
                     </div>");
            }
        }
    }

    /**
     * Este método comprueba si el esquema de 11 tablas existe; si falta, importa database/dblibreria.sql
     */
    public function ensureOfficialSchema(): void {
        try {
            // Estas consultas verifican la existencia de las tablas y columnas del esquema oficial
            $hasDetalle = $this->conn->query("SHOW TABLES LIKE 'detalle_venta'")->fetchColumn();
            $hasAutores = $this->conn->query("SHOW TABLES LIKE 'autores'")->fetchColumn();
            $hasColTotalVentas = false;
            if ($this->conn->query("SHOW TABLES LIKE 'titulos'")->fetchColumn()) {
                $hasColTotalVentas = (bool)$this->conn->query("SHOW COLUMNS FROM `titulos` LIKE 'total_ventas'")->fetchColumn();
            }

            // Esta condición detiene la importación si la estructura oficial ya está instalada
            if ($hasDetalle && $hasAutores && $hasColTotalVentas) {
                return;
            }

            // Esta línea define la ruta física del archivo SQL maestro
            $sqlPath = __DIR__ . '/../database/dblibreria.sql';
            if (!file_exists($sqlPath)) {
                return;
            }

            // Este bloque lee el archivo SQL, descarta comentarios y separa cada sentencia por punto y coma
            $rawSql = file_get_contents($sqlPath);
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

            // Este ciclo ejecuta una por una las sentencias CREATE TABLE e INSERT en MySQL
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
