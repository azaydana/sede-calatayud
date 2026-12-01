<?php
// La conexión con la base de datos bifi, con PDO (RA6, apartado 3).
declare(strict_types=1);

/**
 * Devuelve la conexión. Los datos llegan por variables de entorno (compose.yaml y .env):
 * el panel entra con el rol panel, que solo puede lo que el panel necesita.
 */
function conexion(): PDO
{
    static $pdo = null;              // se crea la primera vez; las siguientes se reutiliza
    if ($pdo === null) {
        $dsn = sprintf('pgsql:host=%s;dbname=%s;connect_timeout=5', getenv('DB_HOST'), getenv('DB_NOMBRE'));
        try {
            $pdo = new PDO($dsn, getenv('DB_USUARIO'), getenv('DB_CLAVE'), [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            error_log('Conexión: ' . $e->getMessage());     // va al registro de Apache
            http_response_code(503);                        // «servicio no disponible»
            exit('El panel no está disponible. Inténtalo dentro de unos minutos.');
        }
    }
    return $pdo;
}
