<?php
/** Cierra la sesión. Va por POST (con token) para que un enlace ajeno no pueda echarte. */
require __DIR__ . '/../inc/app.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('index.php');
}
csrf_comprobar();

$_SESSION = [];
session_regenerate_id(true);
flash('info', 'Has cerrado la sesión.');
redirigir('entrar.php');
