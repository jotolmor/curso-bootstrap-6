<?php
/**
 * Arranque común: todas las páginas empiezan con
 *     require __DIR__ . '/inc/app.php';
 * y así tienen la configuración, la sesión, la base de datos y las funciones.
 */

declare(strict_types=1);

$CONFIG = require __DIR__ . '/../config.php';

// Errores: visibles mientras aprendes, ocultos en producción
error_reporting(E_ALL);
ini_set('display_errors', $CONFIG['depurar'] ? '1' : '0');

// Modo demo: lo usa demo/generar-demo.php para sacar la versión estática
define('MODO_DEMO', getenv('BLOG_DEMO') === '1');

// Sesión con cookies más seguras (no accesibles desde JavaScript)
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']),
    ]);
    session_name('blog_sesion');
    session_start();
}

require __DIR__ . '/db.php';
require __DIR__ . '/funciones.php';
