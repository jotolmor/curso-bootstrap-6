<?php
/**
 * Conexión a la base de datos con PDO.
 *
 * db() devuelve siempre la misma conexión (se crea la primera vez).
 * Usa SIEMPRE consultas preparadas: nunca pegues datos del usuario dentro
 * del texto SQL.
 */

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    global $CONFIG;
    $c = $CONFIG['db'];
    $dsn = "mysql:host={$c['host']};port={$c['puerto']};dbname={$c['nombre']};charset=utf8mb4";

    try {
        $pdo = new PDO($dsn, $c['usuario'], $c['clave'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // los errores lanzan excepciones
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // filas como arrays con nombre
            PDO::ATTR_EMULATE_PREPARES   => false,                  // preparadas de verdad en MySQL
        ]);
    } catch (PDOException $e) {
        http_response_code(500);
        $detalle = $CONFIG['depurar'] ? '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>' : '';
        exit('<h1>No se pudo conectar con la base de datos</h1>'
            . '<p>Revisa que MySQL esté en marcha, que hayas importado <code>sql/blog.sql</code> '
            . 'y los datos de <code>config.php</code>.</p>' . $detalle);
    }

    return $pdo;
}

/** Ejecuta una consulta preparada y devuelve el PDOStatement. */
function consulta(string $sql, array $parametros = []): PDOStatement
{
    $sentencia = db()->prepare($sql);
    $sentencia->execute($parametros);
    return $sentencia;
}
