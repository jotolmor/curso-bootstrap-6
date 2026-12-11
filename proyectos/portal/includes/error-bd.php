<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>No hay conexión con la base de datos</title>
  <style>
    body { font-family: system-ui, sans-serif; max-width: 40rem; margin: 4rem auto; padding: 0 1rem; line-height: 1.6; }
    code { background: #f1f1f4; padding: .1em .35em; border-radius: .25em; }
  </style>
</head>
<body>
  <h1>No hay conexión con la base de datos</h1>
  <p>El portal está bien instalado, pero no consigue hablar con MySQL. Revisa esto:</p>
  <ol>
    <li>¿Está MySQL en marcha? En XAMPP, pulsa <strong>Start</strong> en la fila de MySQL.</li>
    <li>¿Has importado <code>sql/portal.sql</code> en phpMyAdmin?</li>
    <li>¿Coinciden usuario, contraseña y nombre de la base de datos con los de <code>config.php</code>?</li>
  </ol>
  <p>El detalle técnico está en el registro de errores de PHP (en XAMPP: <code>xampp/php/logs/php_error_log</code> o <code>xampp/apache/logs/error.log</code>).</p>
</body>
</html>
