<?php
$errores = [];
$exito = false;

$regexPassword = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9\s])[^\s]{8,24}$/D';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPassword     = is_string($_POST['new_password'] ?? null) ? $_POST['new_password'] : '';
    $confirmPassword = is_string($_POST['confirm_password'] ?? null) ? $_POST['confirm_password'] : '';

    if ($newPassword === '') {
        $errores[] = 'La nueva contraseña es obligatoria.';
    } elseif (preg_match($regexPassword, $newPassword) !== 1) {
        $errores[] = 'La contraseña no cumple con los requisitos de seguridad.';
    }

    if ($confirmPassword === '') {
        $errores[] = 'Debes confirmar tu contraseña.';
    } elseif ($newPassword !== $confirmPassword) {
        $errores[] = 'Las contraseñas no coinciden.';
    }

    if (empty($errores)) {
        $exito = true;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contraseñas</title>
</head>
<body>
    <h1>Formulario para crear contraseñas</h1>

    <?php if ($exito): ?>
        <p style="color: green;">Contraseña creada correctamente.</p>
    <?php endif; ?>

    <?php if (!empty($errores)): ?>
        <ul style="color: red;">
            <?php foreach ($errores as $err): ?>
                <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="new_password">Crea tu contraseña:</label><br>
        <input type="password" id="new_password" name="new_password"><br><br>

        <label for="confirm_password">Confirma tu contraseña:</label><br>
        <input type="password" id="confirm_password" name="confirm_password"><br><br>

        <p>Ayuda: La contraseña debe contener:</p>
        <ul>
            <li>Al menos una letra minúscula.</li>
            <li>Al menos una letra mayúscula.</li>
            <li>Al menos un número.</li>
            <li>Al menos un carácter especial.</li>
            <li>No puede contener espacios en blanco ni saltos de línea.</li>
            <li>Debe tener una longitud mínima de 8 y 24 caracteres como máximo.</li>
        </ul>

        <button type="submit">Enviar</button>
    </form>
</body>
</html>
