<?php

include "conexion.php";

$nombre  = $_POST["nombre"];
$celular = $_POST["celular"];
$nivel   = $_POST["nivel"];
$horario = $_POST["horario"];

$orden = $conexion->prepare("INSERT INTO inscripciones (nombre, celular, nivel, horario) VALUES (?, ?, ?, ?)");
$orden->execute([$nombre, $celular, $nivel, $horario]);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inscripción guardada</title>
<link rel="stylesheet" href="style.css">
</head>

<body class="extras">

  <section class="sola">
    <h1>¡Inscripción guardada!</h1>
    <p><strong><?php echo htmlspecialchars($nombre); ?></strong>, tus datos quedaron guardados en la base de datos.</p>

    <h2>¿Qué quieres hacer ahora?</h2>
    <div class="opciones">
      <a href="inscritos.php">Ver la lista de inscritos</a>
      <a href="bartender.html#formacion">Volver al formulario</a>
    </div>
  </section>

</body>
</html>
