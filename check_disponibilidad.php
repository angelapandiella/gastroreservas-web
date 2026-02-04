<?php
require_once 'db_connection.php';

header('Content-Type: application/json');

$restaurante_id = $_GET['restaurante_id'] ?? null;
$fecha_hora = $_GET['fecha_hora'] ?? null;

if (!$restaurante_id || !$fecha_hora) {
  echo json_encode([
    'disponible' => false,
    'error' => 'Parámetros incompletos'
  ]);
  exit;
}

// Simulamos que el restaurante tiene 10 mesas
$mesas_totales = 10;

// Contar reservas existentes
$stmt = $pdo->prepare(
  "SELECT COUNT(*) AS total
   FROM reservas
   WHERE restaurante_id = :restaurante_id
   AND fecha_hora = :fecha_hora"
);

$stmt->execute([
  ':restaurante_id' => $restaurante_id,
  ':fecha_hora' => $fecha_hora
]);

$resultado = $stmt->fetch();
$reservas_actuales = $resultado['total'];

$mesas_libres = $mesas_totales - $reservas_actuales;

echo json_encode([
  'disponible' => $mesas_libres > 0,
  'mesas_libres' => $mesas_libres
]);
