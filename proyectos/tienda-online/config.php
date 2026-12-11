<?php
// =========================================================
// Configuración de la tienda. CAMBIA AQUÍ tus datos.
// Los valores de abajo son los de XAMPP recién instalado:
// usuario «root» sin contraseña. En un servidor de verdad,
// crea un usuario de MySQL solo para la tienda.
// =========================================================

const DB_HOST = '127.0.0.1';
const DB_PORT = 3306;
const DB_NOMBRE = 'tienda_hoja_raiz';
const DB_USUARIO = 'root';
const DB_CLAVE = '';

// Nombre de la tienda (sale en la cabecera y en los títulos)
const TIENDA_NOMBRE = 'Hoja y Raíz';

// Envío: 4,90 € y gratis a partir de 40 € (en céntimos)
const ENVIO_CENT = 490;
const ENVIO_GRATIS_DESDE_CENT = 4000;

// Productos por página en el catálogo
const POR_PAGINA = 8;

// Dónde están Bootstrap y Bootstrap Icons, RELATIVO a la carpeta
// de la tienda. Por defecto usa los del curso (../../assets/).
// Si copias solo la carpeta de la tienda a otro sitio, copia
// también la carpeta assets/ del curso y cambia esta ruta.
const RUTA_ASSETS_CURSO = '../../assets/';

// true mientras programas (muestra los errores); false en un
// servidor de verdad (los errores van al log, no a la pantalla).
const MODO_DESARROLLO = true;
