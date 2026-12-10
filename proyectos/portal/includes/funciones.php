<?php
// =============================================================
// FUNCIONES DE AYUDA que usan todas las páginas.
// =============================================================

// ---------- Escapar: la regla de oro contra XSS ----------

/**
 * Escapa un texto para pintarlo dentro del HTML.
 * TODO lo que venga del usuario o de la base de datos pasa por aquí:
 *   <?= e($noticia['titulo']) ?>
 */
function e(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Convierte un texto con líneas en blanco en párrafos <p> (ya escapados). */
function parrafos(string $texto): string
{
    $bloques = preg_split('/\R\s*\R/', trim($texto));
    $html = '';
    foreach ($bloques as $bloque) {
        $html .= '<p>' . nl2br(e(trim($bloque))) . "</p>\n";
    }
    return $html;
}

/** 2026-03-14 10:00:00 → "14 de marzo de 2026" */
function fecha_larga(string $fecha): string
{
    $meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio',
              'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
    $marca = strtotime($fecha);
    return date('j', $marca) . ' de ' . $meses[(int) date('n', $marca) - 1] . ' de ' . date('Y', $marca);
}

// ---------- Rutas y enlaces ----------

/**
 * Enlace a una página del portal, funcione desde la carpeta que funcione.
 *   url('noticia.php', ['slug' => 'hola'])  →  noticia.php?slug=hola
 * Desde area/perfil.php el mismo código da  →  ../noticia.php?slug=hola
 */
function url(string $pagina, array $parametros = []): string
{
    if (MODO_DEMO) {
        return url_demo($pagina, $parametros);
    }
    $consulta = $parametros ? '?' . http_build_query($parametros) : '';
    return RAIZ . $pagina . $consulta;
}

/** Archivos propios del portal (CSS, JS, imágenes): recurso('assets/css/portal.css') */
function recurso(string $ruta): string
{
    return (MODO_DEMO ? '../' : RAIZ) . $ruta;
}

/** Archivos de Bootstrap: bootstrap('bootstrap/css/bootstrap.min.css') */
function bootstrap(string $ruta): string
{
    global $config;
    $base = $config['ruta_bootstrap'];
    // Si es una dirección completa (https://… o /…) se usa tal cual.
    if (preg_match('~^(https?:)?/~', $base)) {
        return $base . $ruta;
    }
    return recurso($base . $ruta);
}

/** Envía al navegador a otra página y para el script. */
function redirigir(string $pagina, array $parametros = []): never
{
    header('Location: ' . url($pagina, $parametros));
    exit;
}

/** Nombre del archivo que se está viendo: "index.php", "perfil.php"… */
function pagina_actual(): string
{
    return basename($_SERVER['SCRIPT_NAME']);
}

/** Atributos de un enlace del menú: marca el de la página actual. */
function atributos_menu(string ...$paginas): string
{
    return in_array(pagina_actual(), $paginas, true)
        ? 'class="nav-link active" aria-current="page"'
        : 'class="nav-link"';
}

// ---------- Formularios ----------

function es_post(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

/** Lee un campo de texto del formulario, sin espacios a los lados. */
function campo(string $nombre): string
{
    $valor = $_POST[$nombre] ?? '';
    return is_string($valor) ? trim($valor) : '';
}

/**
 * Token CSRF: un número secreto por sesión que va oculto en cada formulario.
 * Una web ajena no lo conoce, así que no puede enviar formularios en tu nombre.
 */
function token_csrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function campo_csrf(): string
{
    return '<input type="hidden" name="csrf" value="' . e(token_csrf()) . '">';
}

/** Llamar al principio de cada POST. Si el token no coincide, se para. */
function comprobar_csrf(): void
{
    $enviado = $_POST['csrf'] ?? '';
    if (!is_string($enviado) || !hash_equals(token_csrf(), $enviado)) {
        http_response_code(400);
        exit('El formulario ha caducado. Vuelve atrás, recarga la página y prueba otra vez.');
    }
}

/**
 * Atributos de un campo con su estado de error:
 *   <input <?= estado_campo($errores, 'email') ?> …>
 * Si el servidor encontró un error, lo marca en rojo (is-invalid)
 * y avisa al lector de pantalla (aria-invalid).
 */
function estado_campo(array $errores, string $nombre, string $clase = 'form-control'): string
{
    $atributos = 'class="' . $clase . (isset($errores[$nombre]) ? ' is-invalid" aria-invalid="true"' : '"');
    return $atributos . ' aria-describedby="' . e($nombre) . 'Error"';
}

/**
 * El mensaje de error de un campo. Siempre se pinta, pero Bootstrap solo
 * lo enseña cuando el campo es inválido: en el navegador (antes de enviar)
 * se ve el texto por defecto; si lo rechaza el servidor, el suyo.
 */
function error_campo(array $errores, string $nombre, string $porDefecto): string
{
    return '<div class="invalid-feedback" id="' . e($nombre) . 'Error">'
        . e($errores[$nombre] ?? $porDefecto) . '</div>';
}

// ---------- Avisos de una sola vez ("flash") ----------

/** Guarda un aviso para enseñarlo en la SIGUIENTE página que se cargue. */
function avisar(string $texto, string $tipo = 'success'): void
{
    $_SESSION['avisos'][] = ['texto' => $texto, 'tipo' => $tipo];
}

/** Devuelve los avisos pendientes y los borra. */
function sacar_avisos(): array
{
    $avisos = $_SESSION['avisos'] ?? [];
    unset($_SESSION['avisos']);
    return $avisos;
}

// ---------- Usuarios y sesión ----------

/** El usuario que ha iniciado sesión (array) o null si nadie. */
function usuario_actual(): ?array
{
    static $usuario = false;

    if ($usuario === false) {
        $usuario = null;
        if (!empty($_SESSION['usuario_id'])) {
            $usuario = consultar_uno(
                'SELECT id, nombre, email, rol, creado_en FROM usuarios WHERE id = ?',
                [$_SESSION['usuario_id']]
            );
            if ($usuario === null) {          // lo borraron: cerramos su sesión
                unset($_SESSION['usuario_id']);
            }
        }
    }
    return $usuario;
}

function es_admin(): bool
{
    return (usuario_actual()['rol'] ?? '') === 'admin';
}

/** Pon esto al principio de una página privada. */
function exigir_sesion(): array
{
    $usuario = usuario_actual();
    if ($usuario === null) {
        avisar('Entra con tu cuenta para ver esa página.', 'info');
        // Recordamos adónde iba para volver allí después de entrar.
        $_SESSION['volver_a'] = $_SERVER['REQUEST_URI'];
        redirigir('entrar.php');
    }
    return $usuario;
}

function exigir_admin(): array
{
    $usuario = exigir_sesion();
    if ($usuario['rol'] !== 'admin') {
        avisar('Esa sección es solo para administración.', 'warning');
        redirigir('area/index.php');
    }
    return $usuario;
}

/** Inicia la sesión de un usuario (tras comprobar su contraseña). */
function iniciar_sesion(int $idUsuario): void
{
    // Nuevo identificador de sesión: evita el "secuestro de sesión".
    session_regenerate_id(true);
    $_SESSION['usuario_id'] = $idUsuario;
}

// ---------- Demostración estática (puedes ignorarlo) ----------

/** noticia.php?slug=hola → noticia-hola.html. Solo para la copia de GitHub Pages. */
function url_demo(string $pagina, array $parametros): string
{
    // En la demo no hay área privada ni sesiones: todo lo privado lleva a entrar.html.
    if (str_starts_with($pagina, 'area/') || $pagina === 'salir.php') {
        return 'entrar.html';
    }
    $nombre = basename($pagina, '.php');
    if (isset($parametros['slug'])) {
        $nombre .= '-' . $parametros['slug'];
        unset($parametros['slug']);
    }
    foreach ($parametros as $clave => $valor) {
        if ($clave === 'pagina' && (int) $valor === 1) {
            continue;
        }
        $nombre .= '-' . $clave . '-' . $valor;
    }
    return $nombre . '.html';
}
