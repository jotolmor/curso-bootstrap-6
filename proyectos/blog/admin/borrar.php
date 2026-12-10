<?php
/** Borra una entrada (y, por la clave foránea, sus comentarios). Solo por POST. */
require __DIR__ . '/../inc/app.php';
exigir_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('index.php');
}
csrf_comprobar();

$id = (int) ($_POST['id'] ?? 0);
$post = consulta('SELECT titulo FROM posts WHERE id = :id', ['id' => $id])->fetch();

if ($post) {
    consulta('DELETE FROM posts WHERE id = :id', ['id' => $id]);
    flash('success', 'Entrada «' . $post['titulo'] . '» borrada.');
} else {
    flash('warning', 'Esa entrada ya no existía.');
}
redirigir('index.php');
