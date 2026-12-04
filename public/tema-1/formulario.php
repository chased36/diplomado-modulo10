<?php
$errores = [];
$registroExitoso = false;

$nombre = '';
$emailRaw = '';
$edadRaw = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = is_string($_POST['nombre'] ?? null) ? trim($_POST['nombre']) : '';
    $emailRaw = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $edadRaw = is_string($_POST['edad'] ?? null) ? trim($_POST['edad']) : '';

    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $edad = filter_input(INPUT_POST, 'edad', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 18, 'max_range' => 99],
    ]);

    if ($email === null || $email === false) {
        $errores[] = 'La dirección de correo electrónico no es válida.';
    }
    if ($edad === null || $edad === false) {
        $errores[] = 'Debe ser mayor a 18 años y menor de 99.';
    }
    if ($nombre === '') {
        $errores[] = 'El nombre es obligatorio.';
    }

    if (empty($errores)) {
        $registroExitoso = true;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario</title>
</head>
<body>
<?php if ($registroExitoso): ?>
    <h1>Registro exitoso</h1>
    <ul>
        <li>Email: <?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?></li>
        <li>Edad: <?= htmlspecialchars((string) $edad, ENT_QUOTES, 'UTF-8') ?></li>
        <li>Nombre: <?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?></li>
    </ul>
    <a href="">Volver al formulario</a>
<?php else: ?>
    <h1>Formulario de registro al boletín</h1>
    <p>Solo para mayores de 18 años</p>

    <?php if (!empty($errores)): ?>
        <ul style="color: red;">
            <?php foreach ($errores as $err): ?>
                <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="nombre">Nombre completo:</label><br>
        <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?>"><br><br>

        <label for="email">Dirección de correo electrónico</label><br>
        <input type="text" id="email" name="email" value="<?= htmlspecialchars($emailRaw, ENT_QUOTES, 'UTF-8') ?>"><br><br>

        <label for="edad">Edad:</label><br>
        <input type="text" id="edad" name="edad" value="<?= htmlspecialchars($edadRaw, ENT_QUOTES, 'UTF-8') ?>"><br><br>

        <button type="submit">Enviar</button>
    </form>
<?php endif; ?>
</body>
</html>
