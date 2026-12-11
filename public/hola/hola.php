<?php
$error = '';
$saludo = '';
$nombre = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $entrada = $_POST['nombre'] ?? '';
    $nombre = is_string($entrada) ? trim($entrada) : '';

    if ($nombre === '') {
        $error = 'El campo es obligatorio';
    } else {
        $saludo = 'Hola, ' . $nombre . '!';
        $nombre = '';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Hola</title>
</head>
<body>
    <h1>Formulario</h1>
    <form method="POST" action="">
        <label for="nombre">Nombre *</label><br>
        <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?>"><br>
        <small>Ingresa tu nombre de pila</small><br>

        <?php if ($error !== ''): ?>
            <p style="color: red;"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <button type="submit">Enviar</button>
    </form>

    <?php if ($saludo !== ''): ?>
        <p><?= htmlspecialchars($saludo, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
</body>
</html>
