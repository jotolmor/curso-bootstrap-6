<?php
/* =========================================================
   Configuración de la web.
   Con XAMPP no tienes que tocar nada: el usuario de MySQL es
   «root» y no tiene contraseña.

   ¿Tu servidor es distinto? Crea un archivo config.local.php
   al lado de este (no se sube a Git) y define ahí solo lo que
   cambie, por ejemplo:
       <?php
       define('DB_USER', 'mi_usuario');
       define('DB_PASS', 'mi_clave');
   ========================================================= */

if (is_file(__DIR__ . '/config.local.php')) {
    require __DIR__ . '/config.local.php';
}

// Conexión a MySQL / MariaDB
defined('DB_HOST') || define('DB_HOST', '127.0.0.1');
defined('DB_PORT') || define('DB_PORT', 3306);
defined('DB_NAME') || define('DB_NAME', 'inmobiliaria');
defined('DB_USER') || define('DB_USER', 'root');
defined('DB_PASS') || define('DB_PASS', '');

// Nombre de la inmobiliaria (sale en la cabecera, el pie y los títulos)
defined('SITIO_NOMBRE') || define('SITIO_NOMBRE', 'Llave Azul');

// Dónde están Bootstrap y Bootstrap Icons, contando desde esta carpeta.
// Dentro del repositorio del curso están dos carpetas más arriba.
// Si copias solo esta carpeta, copia también assets/bootstrap y
// assets/bootstrap-icons dentro de una carpeta «vendor» y pon 'vendor'.
defined('RUTA_BOOTSTRAP') || define('RUTA_BOOTSTRAP', '../../assets');

// Inmuebles por página en el listado
defined('POR_PAGINA') || define('POR_PAGINA', 6);

// Fotos subidas desde el panel
defined('DIR_SUBIDAS') || define('DIR_SUBIDAS', __DIR__ . '/uploads');
defined('MAX_FOTO_BYTES') || define('MAX_FOTO_BYTES', 3 * 1024 * 1024); // 3 MB

// Muestra los errores de PHP en pantalla (pon false al publicar la web)
defined('MODO_DESARROLLO') || define('MODO_DESARROLLO', true);
