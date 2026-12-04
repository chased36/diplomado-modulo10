<?php
$planetas = [
    ['nombre' => 'Mercurio', 'descripcion' => 'El planeta más cercano al Sol y el más pequeño del sistema solar.'],
    ['nombre' => 'Venus',    'descripcion' => 'Similar a la Tierra en tamaño, con una atmósfera densa y muy caliente.'],
    ['nombre' => 'Tierra',   'descripcion' => 'El tercer planeta desde el Sol y el único conocido con vida. Tiene agua líquida en su superficie y una atmósfera rica en nitrógeno y oxígeno.'],
    ['nombre' => 'Marte',    'descripcion' => 'Conocido como el planeta rojo por el óxido de hierro en su superficie.'],
    ['nombre' => 'Júpiter',  'descripcion' => 'El gigante gaseoso más grande del sistema solar.'],
    ['nombre' => 'Saturno',  'descripcion' => 'Famoso por su extenso y brillante sistema de anillos.'],
    ['nombre' => 'Urano',    'descripcion' => 'Gigante de hielo que rota de lado respecto a su órbita.'],
    ['nombre' => 'Neptuno',  'descripcion' => 'El planeta más alejado del Sol, caracterizado por vientos supersónicos.'],
];

$enviado = array_key_exists('planeta', $_GET);
$planetaRaw = is_string($_GET['planeta'] ?? null) ? trim($_GET['planeta']) : '';

$indice = filter_input(INPUT_GET, 'planeta', FILTER_VALIDATE_INT);
$planetaValido = ($indice !== null && $indice !== false && array_key_exists($indice, $planetas))
    ? $planetas[$indice]
    : null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Planetas</title>
</head>
<body>
    <h1>Planetas</h1>

    <form method="GET" action="">
        <label for="planeta">Número de planeta (0 al 7):</label><br>
        <input
            type="text"
            id="planeta"
            name="planeta"
            value="<?= htmlspecialchars($planetaRaw, ENT_QUOTES, 'UTF-8') ?>"
        >
        <button type="submit">Buscar</button>
    </form>

    <?php if ($planetaValido !== null): ?>
        <h2><?= htmlspecialchars($planetaValido['nombre'], ENT_QUOTES, 'UTF-8') ?></h2>
        <p><?= htmlspecialchars($planetaValido['descripcion'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php elseif ($enviado): ?>
        <p style="color: red;">Indique un número válido de planeta (0 al 7) para conocer su descripción.</p>
    <?php else: ?>
        <p>Indique un número válido de planeta (0 al 7) para conocer su descripción.</p>
    <?php endif; ?>
</body>
</html>
