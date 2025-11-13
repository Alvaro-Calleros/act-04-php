<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabla de multiplicar del 7</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            font-family: Arial, sans-serif;
        }
    </style>
</head>
<body>
    <?php
    $suma = 0;
    ?>

    <article>
        <h1>🔢 Tabla del 7</h1>
        <div>
            <?php
            for ($i = 1; $i <= 10; $i++) {
                $producto = 7 * $i;
                $suma += $producto;
                echo "7 × $i = $producto<br>";
            }
            ?>
        </div>
        <div>
            Sumatoria: <?= $suma ?>
        </div>
    </article>
</body>
</html>