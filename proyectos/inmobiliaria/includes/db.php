<?php
/* =========================================================
   db.php: la conexión a MySQL con PDO.
   db() devuelve siempre la misma conexión (se abre la
   primera vez que la pides).
   ========================================================= */

declare(strict_types=1);

function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // los errores lanzan una excepción
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // filas como arrays ['columna' => valor]
                PDO::ATTR_EMULATE_PREPARES   => false,                  // consultas preparadas de verdad
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            $detalle = MODO_DESARROLLO ? '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>' : '';
            exit('<h1>No se puede conectar con la base de datos</h1>'
                . '<p>¿Está encendido MySQL en XAMPP? ¿Has importado <code>database/inmobiliaria.sql</code>? '
                . 'Revisa los datos de <code>config.php</code>.</p>' . $detalle);
        }
    }

    return $pdo;
}
