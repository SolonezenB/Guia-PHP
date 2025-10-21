<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ejercicios PHP</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
  <header>
    <h1>Práctica de PHP</h1>
  </header>

  <main>
    <section class="menu">
      <h2>Ejercicios básicos</h2>
      <ul>
        <li><a href="ejercicio4.php">Ejercicio 4</a></li>
        <li><a href="ejercicio5.php">Ejercicio 5</a></li>
        <li><a href="ejercicio6.php">Ejercicio 6</a></li>
        <li><a href="ejercicio7.php">Ejercicio 7</a></li>
        <li><a href="ejercicio8.php">Ejercicio 8</a></li>
      </ul>
    </section>
  </main>

  <footer>
    <p>Hecho con ❤️ para practicar PHP</p>
  </footer>
</body>
</html>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ejercicios PHP</title>
</head>
<body>
  <h1>Menú de Ejercicios</h1>
  <ul>
    <li><a href="?ejercicio=5">Ejercicio 5</a></li>
    <li><a href="?ejercicio=6">Ejercicio 6</a></li>
    <li><a href="?ejercicio=7">Ejercicio 7</a></li>
    <li><a href="?ejercicio=8">Ejercicio 8</a></li>
  </ul>

  <hr>

  <?php
    // Cargar el ejercicio según el parámetro
    if (isset($_GET['ejercicio'])) {
        $ej = $_GET['ejercicio'];
        include "ejercicio$ej.php";
    } else {
        echo "<p>Seleccioná un ejercicio del menú para verlo aquí.</p>";
    }
  ?>
</body>
</html>
