<?php
/**
 * Funciones de ayuda del blog.
 */

/* ------------------------------------------------------------------
 * Seguridad: escapar todo lo que se pinta en HTML
 * ------------------------------------------------------------------ */

/** Escapa un texto para pintarlo en HTML. Úsala en TODO dato que venga de la base de datos o del usuario. */
function e(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/* ------------------------------------------------------------------
 * Direcciones (en modo demo apuntan a páginas .html estáticas)
 * ------------------------------------------------------------------ */

function url_inicio(int $pagina = 1): string
{
    if (MODO_DEMO) {
        return $pagina > 1 ? "pagina-$pagina.html" : 'index.html';
    }
    return $pagina > 1 ? "index.php?pagina=$pagina" : 'index.php';
}

function url_post(string $slug): string
{
    return MODO_DEMO ? 'post-' . rawurlencode($slug) . '.html' : 'post.php?slug=' . rawurlencode($slug);
}

function url_categoria(string $slug, int $pagina = 1): string
{
    if (MODO_DEMO) {
        return 'categoria-' . rawurlencode($slug) . ($pagina > 1 ? "-pagina-$pagina" : '') . '.html';
    }
    return 'index.php?categoria=' . rawurlencode($slug) . ($pagina > 1 ? "&pagina=$pagina" : '');
}

function url_busqueda(string $q, int $pagina = 1): string
{
    return 'index.php?q=' . rawurlencode($q) . ($pagina > 1 ? "&pagina=$pagina" : '');
}

/** Redirige a otra página y termina (patrón POST → redirección → GET). */
function redirigir(string $url): never
{
    header('Location: ' . $url);
    exit;
}

/* ------------------------------------------------------------------
 * Textos
 * ------------------------------------------------------------------ */

/** Convierte "¡Hola, Mundo!" en "hola-mundo" para usarlo en la dirección. */
function crear_slug(string $texto): string
{
    $texto = mb_strtolower(trim($texto), 'UTF-8');
    $texto = strtr($texto, [
        'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u',
        'à' => 'a', 'è' => 'e', 'ì' => 'i', 'ò' => 'o', 'ù' => 'u', 'ñ' => 'n', 'ç' => 'c',
    ]);
    $texto = preg_replace('/[^a-z0-9]+/', '-', $texto);
    return trim($texto, '-') ?: 'entrada';
}

/**
 * Pinta el contenido de una entrada. Se guarda como texto sencillo:
 *   - un párrafo por bloque (separa los bloques con una línea en blanco)
 *   - "## Título" crea un subtítulo
 *   - líneas que empiezan por "- " crean una lista
 *   - `código` entre comillas invertidas
 * Primero se escapa todo, así nadie puede colar HTML ni JavaScript.
 */
function formatear_contenido(string $texto): string
{
    $texto = str_replace("\r\n", "\n", trim($texto));
    $bloques = preg_split('/\n\s*\n/', $texto);
    $html = '';

    foreach ($bloques as $bloque) {
        $bloque = trim($bloque);
        if ($bloque === '') {
            continue;
        }
        if (str_starts_with($bloque, '## ')) {
            $html .= '<h2 class="fs-2xl fw-bold mt-8 mb-3">' . formatear_linea(substr($bloque, 3)) . "</h2>\n";
            continue;
        }
        $lineas = explode("\n", $bloque);
        $esLista = array_reduce($lineas, fn($ok, $l) => $ok && str_starts_with(trim($l), '- '), true);
        if ($esLista) {
            $html .= "<ul>\n";
            foreach ($lineas as $l) {
                $html .= '  <li>' . formatear_linea(substr(trim($l), 2)) . "</li>\n";
            }
            $html .= "</ul>\n";
            continue;
        }
        $html .= '<p>' . implode("<br>\n", array_map('formatear_linea', $lineas)) . "</p>\n";
    }
    return $html;
}

/** Escapa una línea y convierte `esto` en <code>esto</code> y **esto** en <strong>esto</strong>. */
function formatear_linea(string $linea): string
{
    $linea = e($linea);
    $linea = preg_replace('/`([^`]+)`/', '<code>$1</code>', $linea);
    return preg_replace('/\*\*([^*]+)\*\*/', '<strong>$1</strong>', $linea);
}

/** "2026-12-10 09:30:00" → "10 de diciembre de 2026" (sin depender de la extensión intl). */
function fecha_es(?string $fecha): string
{
    if (!$fecha) {
        return '';
    }
    $meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio',
              'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
    $t = strtotime($fecha);
    return date('j', $t) . ' de ' . $meses[(int) date('n', $t) - 1] . ' de ' . date('Y', $t);
}

/** Minutos de lectura aproximados (unas 200 palabras por minuto). */
function minutos_lectura(string $texto): int
{
    $palabras = preg_split('/\s+/u', trim(strip_tags($texto)), -1, PREG_SPLIT_NO_EMPTY);
    return max(1, (int) round(count($palabras) / 200));
}

/** Iniciales para el avatar: "Ana García" → "AG". */
function iniciales(string $nombre): string
{
    $partes = preg_split('/\s+/', trim($nombre));
    $ini = '';
    foreach (array_slice($partes, 0, 2) as $p) {
        $ini .= mb_strtoupper(mb_substr($p, 0, 1, 'UTF-8'), 'UTF-8');
    }
    return $ini ?: '?';
}

/* ------------------------------------------------------------------
 * Protección CSRF: cada formulario lleva un código secreto de la sesión
 * ------------------------------------------------------------------ */

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_campo(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

/** Para la petición si el formulario no trae el código correcto. */
function csrf_comprobar(): void
{
    $enviado = $_POST['csrf'] ?? '';
    if (!is_string($enviado) || !hash_equals(csrf_token(), $enviado)) {
        http_response_code(400);
        exit('El formulario ha caducado. Vuelve atrás, recarga la página e inténtalo de nuevo.');
    }
}

/* ------------------------------------------------------------------
 * Mensajes "flash": se guardan en la sesión y se muestran una sola vez
 * ------------------------------------------------------------------ */

function flash(string $tipo, string $mensaje): void
{
    $_SESSION['flash'][] = ['tipo' => $tipo, 'mensaje' => $mensaje];
}

/** Pinta los mensajes pendientes como alertas de Bootstrap y los borra. */
function mostrar_flash(): string
{
    $iconos = ['success' => 'check-circle-fill', 'danger' => 'exclamation-triangle-fill',
               'warning' => 'exclamation-circle-fill', 'info' => 'info-circle-fill'];
    $html = '';
    foreach ($_SESSION['flash'] ?? [] as $f) {
        $icono = $iconos[$f['tipo']] ?? 'info-circle-fill';
        $html .= '<div class="alert theme-' . e($f['tipo']) . ' align-items-center" role="status">'
               . '<i class="bi bi-' . $icono . '" aria-hidden="true"></i>'
               . '<p>' . e($f['mensaje']) . '</p>'
               . '<button type="button" class="btn-close ms-auto flex-shrink-0" data-bs-dismiss="alert" aria-label="Cerrar aviso"></button>'
               . "</div>\n";
    }
    unset($_SESSION['flash']);
    return $html;
}

/* ------------------------------------------------------------------
 * Usuarios del panel
 * ------------------------------------------------------------------ */

function usuario_actual(): ?array
{
    return $_SESSION['usuario'] ?? null;
}

/** Si no hay sesión iniciada, manda a la pantalla de acceso. */
function exigir_login(): array
{
    $u = usuario_actual();
    if (!$u) {
        flash('warning', 'Inicia sesión para entrar en el panel.');
        redirigir('entrar.php');
    }
    return $u;
}

/* ------------------------------------------------------------------
 * Paginación de Bootstrap
 * ------------------------------------------------------------------ */

/**
 * @param callable $url función que recibe un número de página y devuelve su dirección
 */
function paginacion(int $actual, int $totalPaginas, callable $url, string $etiqueta = 'Páginas'): string
{
    if ($totalPaginas <= 1) {
        return '';
    }
    $html = '<nav aria-label="' . e($etiqueta) . '"><ul class="pagination justify-content-center">';

    $html .= $actual > 1
        ? '<li class="page-item"><a class="page-link" href="' . e($url($actual - 1)) . '">Anterior</a></li>'
        : '<li class="page-item disabled"><span class="page-link">Anterior</span></li>';

    for ($i = 1; $i <= $totalPaginas; $i++) {
        $html .= $i === $actual
            ? '<li class="page-item active"><a class="page-link" href="' . e($url($i)) . '" aria-current="page">' . $i . '</a></li>'
            : '<li class="page-item"><a class="page-link" href="' . e($url($i)) . '">' . $i . '</a></li>';
    }

    $html .= $actual < $totalPaginas
        ? '<li class="page-item"><a class="page-link" href="' . e($url($actual + 1)) . '">Siguiente</a></li>'
        : '<li class="page-item disabled"><span class="page-link">Siguiente</span></li>';

    return $html . '</ul></nav>';
}
