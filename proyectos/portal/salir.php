<?php
// =============================================================
// SALIR: cierra la sesión. Solo por POST y con token CSRF.
// =============================================================
require __DIR__ . '/includes/arranque.php';

if (!es_post()) {
    redirigir('index.php');
}
comprobar_csrf();

$_SESSION = [];                 // vaciamos todo lo guardado…
session_regenerate_id(true);    // …y cambiamos el identificador de sesión
avisar('Has cerrado la sesión. ¡Hasta pronto!', 'info');
redirigir('index.php');
