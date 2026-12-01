<?php
// W4: versión del gestor y filas de clientes, con PDO (docs/comprobaciones.md).
declare(strict_types=1);

try {
    $dsn = sprintf('pgsql:host=%s;dbname=%s;connect_timeout=5', getenv('DB_HOST'), getenv('DB_NOMBRE'));
    $pdo = new PDO($dsn, getenv('DB_USUARIO'), getenv('DB_CLAVE'), [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    $version = $pdo->query('SELECT version()')->fetchColumn();
    $filas = $pdo->query('SELECT count(*) FROM clientes')->fetchColumn();
    echo '<h1>Conectado a la Base de Datos</h1>';
    echo '<p>' . htmlspecialchars($version) . '</p>';
    echo '<p>Filas en clientes: ' . (int) $filas . '</p>';
} catch (PDOException $e) {
    error_log('estado.php: ' . $e->getMessage());   // el detalle, al registro de Apache
    http_response_code(503);
    echo '<h1>Sin base de datos</h1>';
}
