<?php
/* =========================================================
   admin/borrar.php: borra un inmueble (solo por POST).
   Las filas de «fotos» se borran solas (ON DELETE CASCADE),
   pero los archivos de /uploads hay que borrarlos a mano.
   ========================================================= */

require __DIR__ . '/../includes/arranque.php';
exigirLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('index.php');
}
comprobarCsrf();

$id = (int) ($_POST['id'] ?? 0);
$inmueble = inmueble($id, false);

if ($inmueble) {
    $fotos = fotosDe($id);
    db()->prepare('DELETE FROM inmuebles WHERE id = ?')->execute([$id]);
    foreach ($fotos as $foto) {
        borrarArchivoFoto($foto['ruta']);
    }
    flash('success', 'Inmueble «' . $inmueble['titulo'] . '» borrado.');
} else {
    flash('warning', 'Ese inmueble ya no existe.');
}

redirigir('index.php');
