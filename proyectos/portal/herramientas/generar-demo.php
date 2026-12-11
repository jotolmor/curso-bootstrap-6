<?php
// =============================================================
// GENERAR LA DEMOSTRACIÓN ESTÁTICA (carpeta demo/)
//
// GitHub Pages no ejecuta PHP. Este script abre el portal con el
// servidor de PHP, guarda cada página como HTML en demo/ y cambia
// los enlaces (noticia.php?slug=hola → noticia-hola.html).
//
// No lo necesitas para usar el portal. Solo si cambias algo y quieres
// actualizar la demo. Con MySQL en marcha y la base importada:
//   php herramientas/generar-demo.php
// =============================================================

if (PHP_SAPI !== 'cli') {
    exit('Este script se ejecuta desde la terminal.');
}

$portal = dirname(__DIR__);
$raiz   = dirname($portal, 2);           // raíz del repositorio (donde está assets/)
$demo   = $portal . '/demo';
$puerto = 8765;

// --- 1. Qué páginas hay (algunas dependen de la base de datos) ---
$config = require $portal . '/config.php';
$pdo = new PDO(
    "mysql:host={$config['bd_servidor']};port={$config['bd_puerto']};dbname={$config['bd_nombre']};charset=utf8mb4",
    $config['bd_usuario'],
    $config['bd_clave']
);
$columna = fn (string $sql) => $pdo->query($sql)->fetchAll(PDO::FETCH_COLUMN);

$paginas = [
    'index.html'         => 'index.php',
    'quienes-somos.html' => 'quienes-somos.php',
    'servicios.html'     => 'servicios.php',
    'noticias.html'      => 'noticias.php',
    'contacto.html'      => 'contacto.php',
    'registro.html'      => 'registro.php',
    'entrar.html'        => 'entrar.php',
];
foreach ($columna('SELECT slug FROM servicios') as $slug) {
    $paginas["servicio-$slug.html"] = "servicio.php?slug=$slug";
    $paginas["contacto-servicio-$slug.html"] = "contacto.php?servicio=$slug";
}
foreach ($columna('SELECT slug FROM noticias') as $slug) {
    $paginas["noticia-$slug.html"] = "noticia.php?slug=$slug";
}
$porPagina = 6;   // igual que POR_PAGINA en noticias.php
$total = (int) $columna('SELECT COUNT(*) FROM noticias')[0];
for ($i = 2; $i <= ceil($total / $porPagina); $i++) {
    $paginas["noticias-pagina-$i.html"] = "noticias.php?pagina=$i";
}
foreach ($pdo->query('SELECT c.slug, COUNT(n.id) AS total FROM categorias c LEFT JOIN noticias n ON n.categoria_id = c.id GROUP BY c.id') as $c) {
    $paginas["noticias-categoria-{$c['slug']}.html"] = "noticias.php?categoria={$c['slug']}";
    for ($i = 2; $i <= ceil($c['total'] / $porPagina); $i++) {
        $paginas["noticias-categoria-{$c['slug']}-pagina-$i.html"] = "noticias.php?categoria={$c['slug']}&pagina=$i";
    }
}

// --- 2. Arrancar el servidor de PHP en modo demostración ---
$nulo = PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null';   // donde tiramos lo que escribe
$servidor = proc_open(
    [PHP_BINARY, '-S', "127.0.0.1:$puerto", '-t', $raiz],
    [['pipe', 'r'], ['file', $nulo, 'w'], ['file', $nulo, 'w']],
    $tuberias,
    null,
    array_merge(getenv(), ['PORTAL_DEMO' => '1'])
);
usleep(500000);

// --- 3. Guardar cada página ---
array_map('unlink', glob("$demo/*.html"));
$base = "http://127.0.0.1:$puerto/proyectos/portal/";
foreach ($paginas as $archivo => $ruta) {
    $html = @file_get_contents($base . $ruta);
    if ($html === false) {
        proc_terminate($servidor);
        exit("Error al leer $ruta. ¿Está MySQL en marcha?\n");
    }
    file_put_contents("$demo/$archivo", $html);
    echo "✔ $archivo\n";
}
proc_terminate($servidor);

// --- 4. Comprobar que no quedan enlaces rotos entre páginas de la demo ---
$rotos = 0;
foreach (glob("$demo/*.html") as $archivo) {
    preg_match_all('/href="([a-z0-9-]+\.html)"/', file_get_contents($archivo), $enlaces);
    foreach (array_unique($enlaces[1]) as $enlace) {
        if (!is_file("$demo/$enlace")) {
            echo '✘ ' . basename($archivo) . " enlaza a $enlace, que no existe\n";
            $rotos++;
        }
    }
}
echo $rotos ? "\nHay $rotos enlaces rotos.\n" : "\nDemo lista: " . count($paginas) . " páginas en demo/\n";
