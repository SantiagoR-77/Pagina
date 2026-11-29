<?php
$conexion = new PDO("sqlite:" . __DIR__ . "/bartender.db");

$conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$conexion->exec("CREATE TABLE IF NOT EXISTS inscripciones (
  id INTEGER PRIMARY KEY AUTOINCREMENT,   -- número automático: 1, 2, 3...
  nombre TEXT NOT NULL,                   -- texto obligatorio
  celular TEXT,
  nivel TEXT,
  horario TEXT,
  fecha TEXT DEFAULT (datetime('now', 'localtime'))  -- fecha y hora: se llena sola
)");

$cantidad = $conexion->query("SELECT COUNT(*) FROM inscripciones")->fetchColumn();
if ($cantidad == 0) {
  $conexion->exec("INSERT INTO inscripciones (nombre, celular, nivel, horario) VALUES
    ('Ana Torres', '3001234567', 'principiante', 'tarde'),
    ('Carlos Ruiz', '3109876543', 'intermedio', 'noche')");
}
?>
