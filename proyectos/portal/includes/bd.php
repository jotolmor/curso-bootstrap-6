<?php
// =============================================================
// BASE DE DATOS con PDO
// bd() devuelve siempre la misma conexión (se abre la primera vez).
// =============================================================

function bd(): PDO
{
    static $pdo = null;
    global $config;

    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $config['bd_servidor'],
            $config['bd_puerto'],
            $config['bd_nombre']
        );

        try {
            $pdo = new PDO($dsn, $config['bd_usuario'], $config['bd_clave'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // los errores lanzan excepción
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // filas como arrays con nombre
                PDO::ATTR_EMULATE_PREPARES   => false,                  // consultas preparadas de verdad
            ]);
        } catch (PDOException $e) {
            // No enseñamos el error técnico al visitante (puede llevar
            // usuario o rutas). Lo dejamos en el registro de errores de PHP.
            error_log('Portal: no se pudo conectar a MySQL: ' . $e->getMessage());
            http_response_code(500);
            require __DIR__ . '/error-bd.php';
            exit;
        }
    }

    return $pdo;
}

/** Ejecuta una consulta preparada y devuelve todas las filas. */
function consultar(string $sql, array $parametros = []): array
{
    $sentencia = bd()->prepare($sql);
    $sentencia->execute($parametros);
    return $sentencia->fetchAll();
}

/** Igual que consultar(), pero devuelve solo la primera fila (o null). */
function consultar_uno(string $sql, array $parametros = []): ?array
{
    $sentencia = bd()->prepare($sql);
    $sentencia->execute($parametros);
    $fila = $sentencia->fetch();
    return $fila === false ? null : $fila;
}

/** Para INSERT, UPDATE y DELETE. Devuelve cuántas filas cambió. */
function ejecutar(string $sql, array $parametros = []): int
{
    $sentencia = bd()->prepare($sql);
    $sentencia->execute($parametros);
    return $sentencia->rowCount();
}
