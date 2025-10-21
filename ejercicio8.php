<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tabla del 2</title>
</head>
<body>
    <h2>Tabla del 2 usando FOR</h2>
    <?php
        for ($i = 1; $i <= 10; $i++) {
            $resultado = 2 * $i;
            echo "2 x $i = $resultado<br>";
        }
    ?>

    <h2>Tabla del 2 usando WHILE</h2>
    <?php
        $i = 1;
        while ($i <= 10) {
            $resultado = 2 * $i;
            echo "2 x $i = $resultado<br>";
            $i++;
        }
    ?>

    <h2>Tabla del 2 usando DO/WHILE</h2>
    <?php
        $i = 1;
        do {
            $resultado = 2 * $i;
            echo "2 x $i = $resultado<br>";
            $i++;
        } while ($i <= 10);
    ?>
</body>
</html>
