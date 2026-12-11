<?php
/* =========================================================
   funciones.php: las piezas que usan todas las páginas.
   ========================================================= */

declare(strict_types=1);

// Las páginas del panel están en /admin, así que tienen que
// subir un nivel para llegar a las demás.
define('RAIZ', basename(dirname($_SERVER['SCRIPT_FILENAME'])) === 'admin' ? '../' : '');

const OPERACIONES = ['venta' => 'Venta', 'alquiler' => 'Alquiler'];

const TIPOS = [
    'piso'    => 'Piso',
    'atico'   => 'Ático',
    'casa'    => 'Casa',
    'chalet'  => 'Chalet',
    'estudio' => 'Estudio',
    'local'   => 'Local',
    'oficina' => 'Oficina',
];

const ORDENES = [
    'recientes'   => 'Más recientes',
    'precio_asc'  => 'Precio: de menor a mayor',
    'precio_desc' => 'Precio: de mayor a menor',
    'superficie'  => 'Más metros',
];

const CERTIFICADOS = ['A', 'B', 'C', 'D', 'E', 'F', 'G'];

/* ---------- 1. Escribir en HTML sin riesgos ---------- */

/** Escapa un texto para meterlo en HTML. Úsala SIEMPRE que pintes datos. */
function e(mixed $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

/** 245000 → «245.000 €»; en alquiler añade «/mes». */
function precio(int|string $euros, string $operacion = 'venta'): string
{
    $texto = number_format((int) $euros, 0, ',', '.') . ' €';
    return $operacion === 'alquiler' ? $texto . '/mes' : $texto;
}

/** La foto puede ser una URL completa o un archivo de /uploads. */
function urlFoto(?string $ruta): string
{
    if ($ruta === null || $ruta === '') {
        return 'https://picsum.photos/seed/sin-foto/1200/800';
    }
    if (preg_match('~^https?://~', $ruta)) {
        return $ruta;
    }
    return RAIZ . 'uploads/' . rawurlencode($ruta);
}

/** Ruta a un archivo de Bootstrap o de los iconos (ver RUTA_BOOTSTRAP en config.php). */
function rutaBootstrap(string $archivo): string
{
    return RAIZ . RUTA_BOOTSTRAP . '/' . $archivo;
}

/** La URL actual con algunos parámetros cambiados (para la paginación y los filtros). */
function urlCon(array $cambios): string
{
    $parametros = array_merge($_GET, $cambios);
    $parametros = array_filter($parametros, fn($v) => $v !== '' && $v !== null);
    $consulta = http_build_query($parametros);
    return basename($_SERVER['SCRIPT_NAME']) . ($consulta ? '?' . $consulta : '');
}

function redirigir(string $url): never
{
    header('Location: ' . $url);
    exit;
}

/* ---------- 2. Mensajes de un solo uso («flash») ---------- */
// Se guardan en la sesión, se muestran en la página siguiente y desaparecen.

function flash(string $tipo, string $texto): void
{
    $_SESSION['flash'][] = ['tipo' => $tipo, 'texto' => $texto];
}

function pintarFlash(): void
{
    foreach ($_SESSION['flash'] ?? [] as $aviso) {
        echo '<div class="alert theme-' . e($aviso['tipo']) . '" role="status">' . e($aviso['texto']) . '</div>';
    }
    unset($_SESSION['flash']);
}

/* ---------- 3. Protección CSRF ---------- */
// Cada formulario lleva un código secreto que solo conoce tu sesión.
// Así, otra web no puede enviar formularios en tu nombre.

function csrfToken(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function campoCsrf(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrfToken()) . '">';
}

function comprobarCsrf(): void
{
    if (!hash_equals(csrfToken(), (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(400);
        exit('La sesión ha caducado. Vuelve atrás, recarga la página e inténtalo otra vez.');
    }
}

/* ---------- 4. Consultas de inmuebles ---------- */

/** Todas las zonas, para los desplegables. */
function zonas(): array
{
    return db()->query('SELECT id, nombre FROM zonas ORDER BY nombre')->fetchAll();
}

/** Lee los filtros de la URL y se queda solo con valores válidos. */
function leerFiltros(array $get): array
{
    // Solo nos valen textos: si alguien manda ?tipo[]=x, se ignora
    $get = array_map(fn($v) => is_string($v) ? $v : '', $get);
    $entero = fn(string $clave) => filter_var($get[$clave] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);

    return [
        'operacion'    => array_key_exists($get['operacion'] ?? '', OPERACIONES) ? $get['operacion'] : '',
        'tipo'         => array_key_exists($get['tipo'] ?? '', TIPOS) ? $get['tipo'] : '',
        'zona'         => $entero('zona') ?: '',
        'precio_min'   => $entero('precio_min') === false ? '' : $entero('precio_min'),
        'precio_max'   => $entero('precio_max') ?: '',
        'habitaciones' => min((int) ($entero('habitaciones') ?: 0), 5) ?: '',
        'q'            => mb_substr(trim((string) ($get['q'] ?? '')), 0, 60),
        'orden'        => array_key_exists($get['orden'] ?? '', ORDENES) ? $get['orden'] : 'recientes',
    ];
}

/**
 * Busca inmuebles publicados con los filtros dados.
 * Devuelve ['total' => nº de resultados, 'filas' => los de esta página].
 *
 * El truco: el WHERE se construye con trozos fijos («precio >= ?»)
 * y los valores van APARTE, en $valores. Nunca se pega lo que
 * escribe el usuario dentro del SQL.
 */
function buscarInmuebles(array $f, int $pagina, int $porPagina = POR_PAGINA): array
{
    $condiciones = ['i.publicado = 1'];
    $valores = [];

    if ($f['operacion'] !== '')    { $condiciones[] = 'i.operacion = ?';    $valores[] = $f['operacion']; }
    if ($f['tipo'] !== '')         { $condiciones[] = 'i.tipo = ?';         $valores[] = $f['tipo']; }
    if ($f['zona'] !== '')         { $condiciones[] = 'i.zona_id = ?';      $valores[] = $f['zona']; }
    if ($f['precio_min'] !== '')   { $condiciones[] = 'i.precio >= ?';      $valores[] = $f['precio_min']; }
    if ($f['precio_max'] !== '')   { $condiciones[] = 'i.precio <= ?';      $valores[] = $f['precio_max']; }
    if ($f['habitaciones'] !== '') { $condiciones[] = 'i.habitaciones >= ?'; $valores[] = $f['habitaciones']; }
    if ($f['q'] !== '') {
        $condiciones[] = '(i.titulo LIKE ? OR i.direccion LIKE ? OR i.referencia LIKE ?)';
        $patron = '%' . addcslashes($f['q'], '%_\\') . '%';
        array_push($valores, $patron, $patron, $patron);
    }

    $where = implode(' AND ', $condiciones);

    // El ORDER BY no admite «?», así que sale de una lista cerrada
    $orden = match ($f['orden']) {
        'precio_asc'  => 'i.precio ASC',
        'precio_desc' => 'i.precio DESC',
        'superficie'  => 'i.superficie DESC',
        default       => 'i.creado DESC, i.id DESC',
    };

    $total = db()->prepare("SELECT COUNT(*) FROM inmuebles i WHERE $where");
    $total->execute($valores);
    $total = (int) $total->fetchColumn();

    $porPagina = max(1, $porPagina);
    $desde = (max(1, $pagina) - 1) * $porPagina;

    $sql = "SELECT i.*, z.nombre AS zona,
                   (SELECT f.ruta FROM fotos f WHERE f.inmueble_id = i.id ORDER BY f.orden, f.id LIMIT 1) AS foto
            FROM inmuebles i
            JOIN zonas z ON z.id = i.zona_id
            WHERE $where
            ORDER BY $orden
            LIMIT $porPagina OFFSET $desde";
    $consulta = db()->prepare($sql);
    $consulta->execute($valores);

    return ['total' => $total, 'filas' => $consulta->fetchAll()];
}

/** Los inmuebles marcados como «destacado» para la portada. */
function destacados(int $cuantos = 3): array
{
    $consulta = db()->prepare(
        'SELECT i.*, z.nombre AS zona,
                (SELECT f.ruta FROM fotos f WHERE f.inmueble_id = i.id ORDER BY f.orden, f.id LIMIT 1) AS foto
         FROM inmuebles i JOIN zonas z ON z.id = i.zona_id
         WHERE i.publicado = 1 AND i.destacado = 1
         ORDER BY i.creado DESC, i.id DESC
         LIMIT ?'
    );
    $consulta->bindValue(1, $cuantos, PDO::PARAM_INT);
    $consulta->execute();
    return $consulta->fetchAll();
}

/** Un inmueble por su id (o null si no existe). */
function inmueble(int $id, bool $soloPublicados = true): ?array
{
    $sql = 'SELECT i.*, z.nombre AS zona FROM inmuebles i JOIN zonas z ON z.id = i.zona_id WHERE i.id = ?';
    if ($soloPublicados) {
        $sql .= ' AND i.publicado = 1';
    }
    $consulta = db()->prepare($sql);
    $consulta->execute([$id]);
    return $consulta->fetch() ?: null;
}

function fotosDe(int $inmuebleId): array
{
    $consulta = db()->prepare('SELECT * FROM fotos WHERE inmueble_id = ? ORDER BY orden, id');
    $consulta->execute([$inmuebleId]);
    return $consulta->fetchAll();
}

/* ---------- 5. Formulario de contacto ---------- */

/**
 * Valida y guarda un mensaje. Devuelve un array de errores
 * ['campo' => 'texto']; si está vacío, todo ha ido bien.
 */
function guardarMensaje(array $post, ?int $inmuebleId): array
{
    $datos = [
        'nombre'   => trim((string) ($post['nombre'] ?? '')),
        'email'    => trim((string) ($post['email'] ?? '')),
        'telefono' => trim((string) ($post['telefono'] ?? '')),
        'mensaje'  => trim((string) ($post['mensaje'] ?? '')),
    ];
    $errores = [];

    // Campo trampa: las personas no lo ven; los robots lo rellenan.
    // Al robot le decimos que todo ha ido bien, pero no guardamos nada.
    if (!empty($post['web'])) {
        return [];
    }

    if (mb_strlen($datos['nombre']) < 2 || mb_strlen($datos['nombre']) > 100) {
        $errores['nombre'] = 'Escribe tu nombre (de 2 a 100 letras).';
    }
    if (!filter_var($datos['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($datos['email']) > 150) {
        $errores['email'] = 'Escribe un email válido, como nombre@dominio.es.';
    }
    if ($datos['telefono'] !== '' && !preg_match('/^[0-9 +]{9,20}$/', $datos['telefono'])) {
        $errores['telefono'] = 'Solo números y espacios (al menos 9 cifras).';
    }
    if (mb_strlen($datos['mensaje']) < 10 || mb_strlen($datos['mensaje']) > 2000) {
        $errores['mensaje'] = 'Cuéntanos algo más (de 10 a 2000 caracteres).';
    }
    if (empty($post['privacidad'])) {
        $errores['privacidad'] = 'Tienes que aceptar la política de privacidad.';
    }

    if (!$errores) {
        db()->prepare('INSERT INTO mensajes (inmueble_id, nombre, email, telefono, mensaje) VALUES (?, ?, ?, ?, ?)')
            ->execute([$inmuebleId, $datos['nombre'], $datos['email'], $datos['telefono'] ?: null, $datos['mensaje']]);
    }

    return $errores;
}

/** Clases y atributos de un campo según tenga error o no. */
function claseCampo(array $errores, string $campo): string
{
    return isset($errores[$campo]) ? ' is-invalid' : '';
}

/* ---------- 6. Panel de administración ---------- */

function usuarioActual(): ?array
{
    return $_SESSION['usuario'] ?? null;
}

function exigirLogin(): array
{
    $usuario = usuarioActual();
    if ($usuario === null) {
        flash('warning', 'Entra con tu usuario para ver el panel.');
        redirigir('login.php');
    }
    return $usuario;
}

function mensajesSinLeer(): int
{
    return (int) db()->query('SELECT COUNT(*) FROM mensajes WHERE leido = 0')->fetchColumn();
}

/** Valida los datos del formulario de inmueble. Devuelve [datos limpios, errores]. */
function validarInmueble(array $post): array
{
    $texto = fn(string $c) => trim((string) ($post[$c] ?? ''));
    $entero = fn(string $c, int $min, int $max) => filter_var($post[$c] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => $min, 'max_range' => $max]]);

    $d = [
        'referencia'   => mb_strtoupper($texto('referencia')),
        'titulo'       => $texto('titulo'),
        'descripcion'  => $texto('descripcion'),
        'operacion'    => $texto('operacion'),
        'tipo'         => $texto('tipo'),
        'zona_id'      => $entero('zona_id', 1, 65535),
        'direccion'    => $texto('direccion'),
        'precio'       => $entero('precio', 1, 100000000),
        'superficie'   => $entero('superficie', 1, 65535),
        'habitaciones' => $entero('habitaciones', 0, 50),
        'banos'        => $entero('banos', 0, 50),
        'energia'      => in_array($texto('energia'), CERTIFICADOS, true) ? $texto('energia') : null,
    ];
    foreach (['ascensor', 'garaje', 'terraza', 'piscina', 'destacado', 'publicado'] as $casilla) {
        $d[$casilla] = empty($post[$casilla]) ? 0 : 1;
    }

    $e = [];
    if (!preg_match('/^[A-Z0-9-]{3,20}$/', $d['referencia'])) $e['referencia'] = 'De 3 a 20 letras, números o guiones (ej.: LA-1013).';
    if (mb_strlen($d['titulo']) < 5 || mb_strlen($d['titulo']) > 150) $e['titulo'] = 'Entre 5 y 150 caracteres.';
    if (mb_strlen($d['descripcion']) < 20) $e['descripcion'] = 'Escribe al menos 20 caracteres.';
    if (!isset(OPERACIONES[$d['operacion']])) $e['operacion'] = 'Elige venta o alquiler.';
    if (!isset(TIPOS[$d['tipo']])) $e['tipo'] = 'Elige un tipo.';
    if ($d['direccion'] === '' || mb_strlen($d['direccion']) > 150) $e['direccion'] = 'Escribe la dirección.';
    if ($d['precio'] === false) $e['precio'] = 'Escribe el precio en euros, sin puntos ni decimales.';
    if ($d['superficie'] === false) $e['superficie'] = 'Escribe los m² (un número).';
    if ($d['habitaciones'] === false) $e['habitaciones'] = 'Un número de 0 a 50.';
    if ($d['banos'] === false) $e['banos'] = 'Un número de 0 a 50.';

    if ($d['zona_id'] === false) {
        $e['zona_id'] = 'Elige una zona.';
    } else {
        $existe = db()->prepare('SELECT COUNT(*) FROM zonas WHERE id = ?');
        $existe->execute([$d['zona_id']]);
        if (!$existe->fetchColumn()) $e['zona_id'] = 'Elige una zona.';
    }

    return [$d, $e];
}

/**
 * Guarda en /uploads las fotos de un <input type="file" name="fotos[]" multiple>.
 * Comprueba el tipo REAL del archivo (no fiarse de la extensión) y le pone un
 * nombre aleatorio. Devuelve [nombres guardados, avisos].
 */
function subirFotos(array $archivos): array
{
    $tipos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $guardadas = [];
    $avisos = [];

    if (!is_dir(DIR_SUBIDAS) || !is_writable(DIR_SUBIDAS)) {
        return [[], ['La carpeta uploads no existe o no tiene permiso de escritura.']];
    }

    foreach ($archivos['error'] ?? [] as $n => $error) {
        $nombreOriginal = (string) ($archivos['name'][$n] ?? '');
        if ($error === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        if ($error !== UPLOAD_ERR_OK) {
            $avisos[] = "«{$nombreOriginal}» no se ha podido subir (¿es demasiado grande?).";
            continue;
        }
        if ($archivos['size'][$n] > MAX_FOTO_BYTES) {
            $avisos[] = "«{$nombreOriginal}» pesa más de " . (MAX_FOTO_BYTES / 1024 / 1024) . ' MB.';
            continue;
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($archivos['tmp_name'][$n]);
        if (!isset($tipos[$mime])) {
            $avisos[] = "«{$nombreOriginal}» no es una foto JPG, PNG o WebP.";
            continue;
        }
        $nombre = bin2hex(random_bytes(12)) . '.' . $tipos[$mime];
        if (move_uploaded_file($archivos['tmp_name'][$n], DIR_SUBIDAS . '/' . $nombre)) {
            $guardadas[] = $nombre;
        } else {
            $avisos[] = "«{$nombreOriginal}» no se ha podido guardar.";
        }
    }

    return [$guardadas, $avisos];
}

/** Borra el archivo de una foto subida (las URL de internet no se tocan). */
function borrarArchivoFoto(string $ruta): void
{
    if (preg_match('~^https?://~', $ruta)) {
        return;
    }
    $archivo = DIR_SUBIDAS . '/' . basename($ruta);
    if (is_file($archivo)) {
        unlink($archivo);
    }
}
