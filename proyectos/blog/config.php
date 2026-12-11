<?php
/**
 * Configuración del blog.
 *
 * Los valores de abajo son los de XAMPP recién instalado (usuario "root" sin
 * contraseña). En un servidor de verdad crea un usuario de MySQL solo para el
 * blog, con su propia contraseña, y cámbialos aquí.
 */

return [
    // Conexión a MySQL / MariaDB
    'db' => [
        'host'     => getenv('BLOG_DB_HOST') ?: '127.0.0.1',
        'puerto'   => getenv('BLOG_DB_PORT') ?: '3306',
        'nombre'   => getenv('BLOG_DB_NAME') ?: 'blog_bootstrap',
        'usuario'  => getenv('BLOG_DB_USER') ?: 'root',
        'clave'    => getenv('BLOG_DB_PASS') ?: '',
    ],

    // Datos del sitio
    'sitio' => [
        'nombre'      => 'Cuaderno de Código',
        'lema'        => 'Apuntes sobre diseño web, Bootstrap y PHP',
        'por_pagina'  => 6,   // entradas por página en el listado
    ],

    // Muestra los errores de PHP en pantalla. Ponlo en false en producción.
    'depurar' => true,
];
