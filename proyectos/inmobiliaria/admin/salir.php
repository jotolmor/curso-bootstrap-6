<?php
/* admin/salir.php: cerrar la sesión (solo por POST, con CSRF). */

require __DIR__ . '/../includes/arranque.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('index.php');
}
comprobarCsrf();

$_SESSION = [];
session_regenerate_id(true);
flash('info', 'Has salido del panel. ¡Hasta pronto!');
redirigir('login.php');
