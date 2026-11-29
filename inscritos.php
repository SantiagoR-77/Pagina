<?php
// LEE las inscripciones guardadas en SQLite y las muestra en una tabla.

// 1. Conectarse a la base de datos
include "conexion.php";

// 2. Pedir todos los inscritos, de los más nuevos a los más viejos.
//    fetchAll() trae todas las filas de una vez y las guarda en $inscritos.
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
      </tr>
      <?php
      // 3. Recorrer los inscritos: cada vuelta del foreach es una persona (una fila).
      //    htmlspecialchars evita que un texto guardado dañe la página.
      foreach ($inscritos as $fila) {
        echo "<tr>";
        echo "<td>" . $fila["id"] . "</td>";
        echo "<td>" . htmlspecialchars($fila["nombre"]) . "</td>";
        echo "<td>" . htmlspecialchars($fila["celular"]) . "</td>";
        echo "<td>" . htmlspecialchars($fila["nivel"]) . "</td>";
        echo "<td>" . htmlspecialchars($fila["horario"]) . "</td>";
        echo "<td>" . $fila["fecha"] . "</td>";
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
