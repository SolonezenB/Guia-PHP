<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Número Aleatorio en Palabras</title>
</head>
<body>
    <?php
        // Generar un número aleatorio entre 1 y 3
        $numero = rand(1, 3);

        // Mostrar el número en palabras usando if
        if ($numero == 1) {
            echo "Uno";
        } elseif ($numero == 2) {
            echo "Dos";
        } elseif ($numero == 3) {
            echo "Tres";
        }
    ?>
</body>
</html>
