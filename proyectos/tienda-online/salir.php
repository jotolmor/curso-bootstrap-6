<?php
// =========================================================
// Cerrar sesión. Solo por POST y con token CSRF: un simple
// enlace <img src="salir.php"> en otra web no te echa.
// =========================================================
require __DIR__ . '/inc/funciones.php';

if (!es_post()) {
    redirigir('index.php');
}
csrf_comprobar();

// Vaciamos la sesión, borramos su cookie y la destruimos
$_SESSION = [];
$cookie = session_get_cookie_params();
setcookie(session_name(), '', [
    'expires'  => time() - 3600,
    'path'     => $cookie['path'],
    'domain'   => $cookie['domain'],
    'secure'   => $cookie['secure'],
    'httponly' => $cookie['httponly'],
    'samesite' => $cookie['samesite'],
]);
session_destroy();

// Nueva sesión limpia solo para el mensaje de despedida
session_start();
flash('info', 'Has salido de tu cuenta. ¡Hasta pronto!');
redirigir('index.php');
