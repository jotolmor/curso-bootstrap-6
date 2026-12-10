<?php
// =============================================================
// ARRANQUE: lo primero que carga cada página.
// Lee la configuración, abre la sesión y carga las funciones.
// =============================================================

declare(strict_types=1);

// Carpeta raíz del portal en el disco (la que contiene config.php).
define('PORTAL_DIR', dirname(__DIR__));

$config = require PORTAL_DIR . '/config.php';

if ($config['mostrar_errores']) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
}

// Modo demostración: solo lo usa herramientas/generar-demo.php para sacar
// la copia estática (HTML) que se ve en GitHub Pages. No lo necesitas.
define('MODO_DEMO', getenv('PORTAL_DEMO') === '1');

// RAIZ: cómo llegar desde la página actual a la raíz del portal.
// En index.php es "" y en area/perfil.php es "../". Se calcula solo.
$carpetaPagina = realpath(dirname($_SERVER['SCRIPT_FILENAME']));
$relativa = trim(substr($carpetaPagina, strlen(PORTAL_DIR)), DIRECTORY_SEPARATOR);
$profundidad = $relativa === '' ? 0 : count(explode(DIRECTORY_SEPARATOR, $relativa));
define('RAIZ', str_repeat('../', $profundidad));

// Sesión con cookies más seguras.
session_set_cookie_params([
    'httponly' => true,      // JavaScript no puede leer la cookie
    'samesite' => 'Lax',     // No se envía desde formularios de otras webs
    'secure'   => !empty($_SERVER['HTTPS']),
]);
session_name('atalaya_sesion');
session_start();

require __DIR__ . '/funciones.php';
require __DIR__ . '/bd.php';
