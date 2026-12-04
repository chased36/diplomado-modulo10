<?php
$errores = [];
$exito = false;
$curp = '';
$rfc = '';

$regexCURP = '/^[A-Z][AEIOUX][A-Z]{2}\d{2}(0[1-9]|1[0-2])(0[1-9]|[12]\d|3[01])[HM](AS|BC|BS|CC|CS|CH|CL|CM|DF|DG|GT|GR|HG|JC|MC|MN|MS|NT|NL|OC|PL|QT|QR|SP|SL|SR|TC|TS|TL|VZ|YN|ZS|NE)[B-DF-HJ-NP-TV-Z]{3}[A-Z\d]\d$/i';
$regexRFC  = '/^[A-ZÑ&]{3,4}\d{2}(0[1-9]|1[0-2])(0[1-9]|[12]\d|3[01])([A-Z\d]{2}[A\d])?$/iu';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $curp = is_string($_POST['curp'] ?? null) ? mb_strtoupper(trim($_POST['curp']), 'UTF-8') : '';
    $rfc  = is_string($_POST['rfc'] ?? null)  ? mb_strtoupper(trim($_POST['rfc']), 'UTF-8')  : '';

    if ($curp === '' || preg_match($regexCURP, $curp) !== 1) {
        $errores[] = 'La CURP no tiene un formato válido.';
    }
    if ($rfc === '' || preg_match($regexRFC, $rfc) !== 1) {
        $errores[] = 'El RFC no tiene un formato válido.';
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
    <title>CURP y RFC</title>
</head>
<body>
<?php if ($exito): ?>
    <h1>Registro de CURP y RFC exitoso</h1>
    <ul>
        <li>CURP: <?= htmlspecialchars($curp, ENT_QUOTES, 'UTF-8') ?></li>
        <li>RFC: <?= htmlspecialchars($rfc, ENT_QUOTES, 'UTF-8') ?></li>
    </ul>
    <a href="">Volver al formulario de captura</a>
<?php else: ?>
    <h1>Formulario de registro con CURP y RFC</h1>

    <?php if (!empty($errores)): ?>
        <ul style="color: red;">
            <?php foreach ($errores as $err): ?>
                <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="curp">CURP:</label><br>
        <input type="text" id="curp" name="curp" value="<?= htmlspecialchars($curp, ENT_QUOTES, 'UTF-8') ?>"><br><br>

        <label for="rfc">RFC:</label><br>
        <input type="text" id="rfc" name="rfc" value="<?= htmlspecialchars($rfc, ENT_QUOTES, 'UTF-8') ?>"><br><br>

        <button type="submit">Enviar</button>
    </form>
<?php endif; ?>
</body>
</html>
