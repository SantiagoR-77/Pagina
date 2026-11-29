<?php

include "conexion.php";

$id = $_POST["id"];

$orden = $conexion->prepare("DELETE FROM inscripciones WHERE id = ?");
$orden->execute([$id]);

header("Location: inscritos.php");
?>
