<?php

include "conexion.php";

$inscritos = $conexion->query("SELECT * FROM inscripciones ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inscritos al curso</title>
<link rel="stylesheet" href="style.css">
</head>

<body class="extras">

  <section class="sola">
    <h1>Inscritos al curso de bartender</h1>
    <p>Hay <strong><?php echo count($inscritos); ?></strong> personas inscritas. Estos datos vienen del archivo <strong>bartender.db</strong>, tabla <strong>inscripciones</strong>.</p>

    <table class="datos">
      <tr>
        <th>#</th>
        <th>Nombre</th>
        <th>Celular</th>
        <th>Nivel</th>
        <th>Horario</th>
        <th>Fecha</th>
        <th>Eliminar</th>
      </tr>
      <?php

      foreach ($inscritos as $fila) {
        echo "<tr>";
        echo "<td>" . $fila["id"] . "</td>";
        echo "<td>" . htmlspecialchars($fila["nombre"]) . "</td>";
        echo "<td>" . htmlspecialchars($fila["celular"]) . "</td>";
        echo "<td>" . htmlspecialchars($fila["nivel"]) . "</td>";
        echo "<td>" . htmlspecialchars($fila["horario"]) . "</td>";
        echo "<td>" . $fila["fecha"] . "</td>";
        // Botón para borrar a esta persona: envía su id a eliminar.php
        echo "<td>";
        echo "<form action='eliminar.php' method='post' onsubmit=\"return confirm('¿Seguro que quieres eliminar a este inscrito?')\">";
        echo "<input type='hidden' name='id' value='" . $fila["id"] . "'>";
        echo "<input type='submit' value='Eliminar' class='eliminar'>";
        echo "</form>";
        echo "</td>";
        echo "</tr>";
      }
      ?>
    </table>

    <h2>¿Qué quieres hacer ahora?</h2>
    <div class="opciones">
      <a href="bartender.html#formacion">Ir al formulario de inscripción</a>
      <a href="extras.html#inicio">Volver al inicio</a>
    </div>
  </section>

</body>
</html>
