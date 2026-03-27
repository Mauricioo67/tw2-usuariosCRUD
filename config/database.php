<?php
/**
 * Nombre: johny mauricio mita gutierrez
 * Modificación: Verificación de configuración de conexión a la base de datos.
 * Fecha: 26/03/2026
 */
function getDB(): PDO {
    // Parámetros de conexión al servidor de base de datos
    $host = '192.168.1.11';
    $port = 3306;
    $dbname = 'db01';
    $user = 'root';
    $password = 'Mauricio123';
    $charset = 'utf8mb4';

    // Construcción de la cadena DSN (Data Source Name)
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=$charset";

    /**
     * Configuraciones de seguridad y eficiencia para PDO:
     * - ATTR_ERRMODE: Lanza excepciones en caso de error SQL.
     * - ATTR_DEFAULT_FETCH_MODE: Devuelve los resultados como arreglos asociativos por defecto.
     * - ATTR_EMULATE_PREPARES: Desactiva emulación para usar sentencias preparadas nativas de MySQL.
     */
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    try {
        // Retorna la conexión exitosa mediante el objeto PDO
        return new PDO($dsn, $user, $password, $options);
    } catch (PDOException $e) {
        // En caso de error, detiene la ejecución con un mensaje descriptivo
        throw new PDOException("Error de conexión: " . $e->getMessage(), (int)$e->getCode());
    }
}