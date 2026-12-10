<?php
// =============================================================
// CONFIGURACIÓN DEL PORTAL
// Es el único archivo que tienes que tocar para instalarlo.
// Los valores de abajo son los de XAMPP recién instalado.
// =============================================================

return [
    // --- Base de datos (MySQL o MariaDB) ---
    'bd_servidor' => '127.0.0.1',   // "localhost" también vale
    'bd_puerto'   => 3306,
    'bd_nombre'   => 'portal_atalaya',
    'bd_usuario'  => 'root',        // En XAMPP el usuario es root…
    'bd_clave'    => '',            // …y no tiene contraseña.

    // --- Dónde está Bootstrap ---
    // Por defecto se usa la copia del curso (carpeta assets/ de la raíz
    // del repositorio). Si copias SOLO la carpeta del portal a otro sitio,
    // copia también assets/bootstrap y assets/bootstrap-icons dentro de
    // portal/assets/ y cambia esto a 'assets/'.
    'ruta_bootstrap' => '../../assets/',

    // --- Sitio ---
    'nombre_sitio' => 'Atalaya',
    'mostrar_errores' => true,      // Ponlo en false cuando lo publiques.
];
