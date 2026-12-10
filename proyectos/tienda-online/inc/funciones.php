<?php
// =========================================================
// Arranque común: TODAS las páginas empiezan con
//   require __DIR__ . '/inc/funciones.php';
// Carga la configuración, abre la sesión y define las
// funciones que usamos en toda la tienda.
// =========================================================

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/db.php';

if (MODO_DESARROLLO) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
}

// ---- Sesión segura --------------------------------------
// httponly: el JavaScript no puede leer la cookie.
// samesite=Lax: otra web no puede enviar formularios con tu sesión.
// secure: solo por HTTPS (se activa solo si la página va por HTTPS).
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
session_name('tienda_sesion');
session_start();

// ---- Escapar lo que se pinta en el HTML -----------------
// REGLA DE ORO: todo dato que venga de la base de datos o del
// usuario pasa por e() antes de salir en la página.
function e(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// 2490 → "24,90 €"
function euros(int $centimos): string
{
    return number_format($centimos / 100, 2, ',', '.') . ' €';
}

// "24,90" o "24.90" → 2490 (para el formulario del panel)
function a_centimos(string $texto): ?int
{
    $texto = str_replace([' ', '€'], '', $texto);
    $texto = str_replace(',', '.', $texto);
    if (!preg_match('/^\d+(\.\d{1,2})?$/', $texto)) {
        return null;
    }
    return (int) round(((float) $texto) * 100);
}

function redirigir(string $url): never
{
    header('Location: ' . $url);
    exit;
}

// ---- Mensajes de un solo uso («flash») ------------------
// Se guardan en la sesión y se muestran en la siguiente página.
function flash(string $tipo, string $mensaje): void
{
    $_SESSION['flash'][] = ['tipo' => $tipo, 'mensaje' => $mensaje];
}

function sacar_flashes(): array
{
    $mensajes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $mensajes;
}

// ---- Protección CSRF ------------------------------------
// Cada formulario POST lleva un token secreto de la sesión.
// Si llega una petición sin él (o con otro), la rechazamos.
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

function csrf_comprobar(): void
{
    $enviado = $_POST['csrf'] ?? '';
    if (!is_string($enviado) || !hash_equals(csrf_token(), $enviado)) {
        http_response_code(400);
        exit('La sesión ha caducado. Vuelve atrás, recarga la página e inténtalo de nuevo.');
    }
}

function es_post(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

// ---- Usuarios -------------------------------------------
function usuario(): ?array
{
    return $_SESSION['usuario'] ?? null;
}

function es_admin(): bool
{
    return (usuario()['rol'] ?? '') === 'admin';
}

function iniciar_sesion(array $fila): void
{
    // Nuevo identificador de sesión al entrar: evita que alguien
    // que conociera el anterior se cuele (fijación de sesión).
    session_regenerate_id(true);
    $_SESSION['usuario'] = [
        'id'     => (int) $fila['id'],
        'nombre' => $fila['nombre'],
        'email'  => $fila['email'],
        'rol'    => $fila['rol'],
    ];
}

// Si no hay sesión, manda al login y luego vuelve aquí.
function exigir_login(string $raiz = ''): array
{
    if (!usuario()) {
        flash('info', 'Entra en tu cuenta para continuar.');
        $volver = $_SERVER['REQUEST_URI'] ?? '';
        redirigir($raiz . 'login.php?volver=' . urlencode($volver));
    }
    return usuario();
}

function exigir_admin(): void
{
    exigir_login('../');
    if (!es_admin()) {
        http_response_code(403);
        exit('Solo para administradores.');
    }
}

// Solo dejamos volver a direcciones de NUESTRA web (nada de
// «?volver=https://web-mala.com»).
function url_segura(string $url, string $porDefecto = 'index.php'): string
{
    if ($url === '' || !str_starts_with($url, '/') || str_starts_with($url, '//')) {
        return $porDefecto;
    }
    return $url;
}

// ---- Imágenes de producto -------------------------------
// En la base de datos puede haber una URL (http...) o el nombre
// de un archivo subido desde el panel a uploads/productos/.
function imagen_url(string $imagen, string $raiz = ''): string
{
    if ($imagen === '') {
        return $raiz . 'assets/sin-foto.svg';
    }
    if (preg_match('#^https?://#', $imagen)) {
        return $imagen;
    }
    return $raiz . 'uploads/productos/' . rawurlencode($imagen);
}

// ---- Carrito (en la sesión) -----------------------------
// $_SESSION['carrito'] = [ id_producto => cantidad, ... ]
// Solo guardamos IDs y cantidades. Los precios SIEMPRE se leen
// de la base de datos: el navegador no puede cambiarlos.
function carrito(): array
{
    return $_SESSION['carrito'] ?? [];
}

function carrito_unidades(): int
{
    return array_sum(carrito());
}

function carrito_poner(int $productoId, int $cantidad): void
{
    if ($cantidad <= 0) {
        unset($_SESSION['carrito'][$productoId]);
    } else {
        $_SESSION['carrito'][$productoId] = min($cantidad, 99);
    }
}

function carrito_vaciar(): void
{
    unset($_SESSION['carrito']);
}

// Devuelve las líneas con datos frescos de la base de datos y
// los totales. Ajusta las cantidades al stock que haya.
function carrito_detalle(): array
{
    $lineas = [];
    $productos = 0;
    $avisos = [];
    $ids = array_keys(carrito());

    if ($ids) {
        // Un «?» por cada id: IN (?, ?, ?)
        $huecos = implode(',', array_fill(0, count($ids), '?'));
        $consulta = db()->prepare(
            "SELECT id, nombre, precio_cent, stock, imagen
               FROM productos
              WHERE activo = 1 AND id IN ($huecos)"
        );
        $consulta->execute($ids);
        $filas = array_column($consulta->fetchAll(), null, 'id');

        foreach (carrito() as $id => $cantidad) {
            $p = $filas[$id] ?? null;
            if (!$p || $p['stock'] < 1) {
                carrito_poner($id, 0);
                $avisos[] = 'Hemos quitado un producto que ya no está disponible.';
                continue;
            }
            if ($cantidad > $p['stock']) {
                $cantidad = (int) $p['stock'];
                carrito_poner($id, $cantidad);
                $avisos[] = 'Solo quedan ' . $cantidad . ' de «' . $p['nombre'] . '»: hemos ajustado la cantidad.';
            }
            $subtotal = $p['precio_cent'] * $cantidad;
            $productos += $subtotal;
            $lineas[] = $p + ['cantidad' => $cantidad, 'subtotal_cent' => $subtotal];
        }
    }

    $envio = ($productos === 0 || $productos >= ENVIO_GRATIS_DESDE_CENT) ? 0 : ENVIO_CENT;

    return [
        'lineas'         => $lineas,
        'productos_cent' => $productos,
        'envio_cent'     => $envio,
        'total_cent'     => $productos + $envio,
        'avisos'         => $avisos,
    ];
}

// ---- Pequeñas ayudas para las vistas --------------------
function estado_pedido(string $estado): string
{
    $temas = [
        'pendiente' => 'warning',
        'pagado'    => 'info',
        'enviado'   => 'primary',
        'entregado' => 'success',
        'cancelado' => 'danger',
    ];
    $tema = $temas[$estado] ?? 'secondary';
    return '<span class="badge badge-subtle theme-' . $tema . '">' . e(ucfirst($estado)) . '</span>';
}

function fecha(string $fechaSql): string
{
    return date('d/m/Y H:i', strtotime($fechaSql));
}

// Migas de pan (breadcrumb) de Bootstrap 6.
// migas(['Inicio' => 'index.php', 'Catálogo' => null])
// El último elemento es la página actual.
function migas(array $items): string
{
    $html = [];
    $ultimo = array_key_last($items);
    foreach ($items as $texto => $href) {
        if ($texto === $ultimo) {
            $html[] = '<li class="breadcrumb-item"><a class="breadcrumb-link active" href="' . e($_SERVER['REQUEST_URI'] ?? '#')
                    . '" aria-current="page">' . e((string) $texto) . '</a></li>';
        } else {
            $html[] = '<li class="breadcrumb-item"><a class="breadcrumb-link" href="' . e($href) . '">' . e((string) $texto) . '</a></li>';
        }
    }
    return '<nav aria-label="Estás en"><ol class="breadcrumb">'
         . implode('<li class="breadcrumb-divider" aria-hidden="true"></li>', $html)
         . '</ol></nav>';
}
