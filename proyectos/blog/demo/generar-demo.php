<?php
/**
 * Genera la DEMO ESTÁTICA del blog (las páginas .html de esta carpeta).
 *
 * GitHub Pages no ejecuta PHP, así que para enseñar el blog en la web del
 * curso guardamos una "foto" en HTML de cada página. Para volver a sacarla
 * (por ejemplo, después de cambiar el diseño):
 *
 *     php demo/generar-demo.php
 *
 * desde la carpeta del blog, con MySQL en marcha y sql/blog.sql importado.
 * Solo se ejecuta desde la terminal, nunca desde el navegador.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$raiz   = dirname(__DIR__);
$puerto = 8765;

// 1. Arrancamos el servidor de PHP en modo demo (BLOG_DEMO=1)
$servidor = proc_open(
    [PHP_BINARY, '-S', "127.0.0.1:$puerto", '-t', $raiz],
    [1 => ['file', '/dev/null', 'w'], 2 => ['file', '/dev/null', 'w']],
    $tuberias,
    $raiz,
    ['BLOG_DEMO' => '1'] + getenv()
);
usleep(500000);

// 2. Sacamos de la base de datos qué páginas existen
putenv('BLOG_DEMO=1');
require $raiz . '/inc/app.php';
$porPagina = (int) $CONFIG['sitio']['por_pagina'];

$paginas = [];   // archivo .html => dirección PHP
$total = (int) consulta("SELECT COUNT(*) FROM posts WHERE estado = 'publicado'")->fetchColumn();
for ($n = 1; $n <= max(1, ceil($total / $porPagina)); $n++) {
    $paginas[url_inicio($n)] = 'index.php' . ($n > 1 ? "?pagina=$n" : '');
}
$cats = consulta(
    "SELECT c.slug, COUNT(p.id) AS total FROM categorias c
       LEFT JOIN posts p ON p.categoria_id = c.id AND p.estado = 'publicado'
      GROUP BY c.id, c.slug"
)->fetchAll();
foreach ($cats as $c) {
    for ($n = 1; $n <= max(1, ceil($c['total'] / $porPagina)); $n++) {
        $paginas[url_categoria($c['slug'], $n)] = 'index.php?categoria=' . urlencode($c['slug']) . ($n > 1 ? "&pagina=$n" : '');
    }
}
foreach (consulta("SELECT slug FROM posts WHERE estado = 'publicado'")->fetchAll() as $p) {
    $paginas[url_post($p['slug'])] = 'post.php?slug=' . urlencode($p['slug']);
}

// 3. Borramos la demo anterior y guardamos cada página
foreach (glob(__DIR__ . '/*.html') as $viejo) {
    unlink($viejo);
}
foreach ($paginas as $archivo => $url) {
    $html = file_get_contents("http://127.0.0.1:$puerto/$url");
    if ($html === false) {
        fwrite(STDERR, "No se pudo leer $url\n");
        continue;
    }
    // Las páginas de la demo viven en demo/, así que los recursos están un nivel más arriba
    $html = str_replace(['href="assets/', 'src="assets/'], ['href="../assets/', 'src="../assets/'], $html);
    file_put_contents(__DIR__ . '/' . $archivo, $html);
    echo "  ✓ demo/$archivo\n";
}

proc_terminate($servidor);
echo count($paginas) . " páginas generadas.\n";
