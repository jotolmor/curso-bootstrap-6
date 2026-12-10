<?php
// =========================================================
// Conexión a MySQL con PDO.
// Una sola conexión para toda la petición: la pide quien la
// necesite con db().
// =========================================================

function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT
             . ';dbname=' . DB_NOMBRE . ';charset=utf8mb4';

        try {
            $pdo = new PDO($dsn, DB_USUARIO, DB_CLAVE, [
                // Si algo falla, lanza una excepción (no lo calla)
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                // Las filas llegan como arrays con nombre: $fila['precio_cent']
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                // Consultas preparadas de verdad en el servidor
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            error_log('Error de conexión: ' . $e->getMessage());
            http_response_code(500);
            $detalle = MODO_DESARROLLO
                ? '<p><small>' . htmlspecialchars($e->getMessage()) . '</small></p>'
                : '';
            exit('<!doctype html><meta charset="utf-8"><title>Sin base de datos</title>'
               . '<body style="font-family:system-ui;max-width:40rem;margin:4rem auto;padding:0 1rem">'
               . '<h1>No puedo conectar con la base de datos 😕</h1>'
               . '<p>Comprueba que MySQL está en marcha (en XAMPP, botón <b>Start</b> de MySQL), '
               . 'que has importado <code>sql/tienda.sql</code> y que los datos de <code>config.php</code> son correctos.</p>'
               . $detalle . '</body>');
        }
    }

    return $pdo;
}
