<?php
/**
 * Clase Database
 * Patrón: Singleton
 * Responsabilidad: Gestionar la conexión a MySQL usando PDO.
 */
class Database {
    private static ?Database $instance = null;
    private PDO $connection;

    // Constructor privado: Se conecta al instanciarse
    private function __construct() {
        try {
            // Reemplaza estas constantes con las de tu DatabaseConfig
            $dsn = "mysql:host=" . DatabaseConfig::DB_HOST . ";dbname=" . DatabaseConfig::DB_NAME . ";charset=utf8mb4";
            
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Obliga a PDO a lanzar excepciones si hay error SQL
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Te devuelve los datos como Array Asociativo (igual que fetch_all de mysqli)
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            $this->connection = new PDO($dsn, DatabaseConfig::DB_USER, DatabaseConfig::DB_PASS, $options);

            // Ajuste de zona horaria para CDMX (Igual que tenías en Basket Pro)
            $this->connection->exec("SET time_zone = '-06:00'");

        } catch (PDOException $e) {
            // Respuesta JSON directa en caso de error crítico de BD
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => 'Error de conexión: ' . $e->getMessage()]);
            exit;
        }
    }
    
    /**
     * Devuelve la fecha y hora actual de México para usar en INSERT/UPDATE
     */
    public static function now(): string {
        return date('Y-m-d H:i:s');
    }

    // Método estático para obtener LA instancia de la clase Database
    public static function getInstance(): Database {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    // Método público para obtener la conexión PDO (usado por los repositorios)
    public function getConnection(): PDO {
        return $this->connection;
    }
    
    // Evitar clonación
    private function __clone() {}
}
?>