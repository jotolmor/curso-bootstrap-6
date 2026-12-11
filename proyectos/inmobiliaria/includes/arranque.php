<?php
/* =========================================================
   arranque.php: lo primero que carga cada página.
   Lee la configuración, abre la sesión y trae las funciones.
   ========================================================= */

declare(strict_types=1);

require_once __DIR__ . '/../config.php';

if (MODO_DESARROLLO) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
}

// Sesión con cookie segura: no la lee JavaScript y no viaja en peticiones de otras webs
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
session_start();

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/funciones.php';
