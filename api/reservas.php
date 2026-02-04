<?php
session_start();
require_once __DIR__ . '/../db_connection.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

/*
=================================
GET → SOLO ADMIN Y PROPIETARIO
=================================
*/
if ($method === 'GET') {

  // Comprobar sesión
  if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') {
    echo json_encode(['error' => 'Acceso no autorizado']);
    exit;
  }

  $restaurante_id = $_GET['restaurante_id'] ?? null;

  if (!$restaurante_id) {
    echo json_encode(['error' => 'restaurante_id requerido']);
    exit;
  }

  // Comprobar que el admin es propietario del restaurante
  $stmt = $pdo->prepare(
    "SELECT id FROM restaurantes
     WHERE id = :restaurante_id AND admin_id = :admin_id"
  );

  $stmt->execute([
    ':restaurante_id' => $restaurante_id,
    ':admin_id' => $_SESSION['user_id']
  ]);

  if ($stmt->rowCount() === 0) {
    echo json_encode(['error' => 'No tienes permisos sobre este restaurante']);
    exit;
  }

  // Obtener reservas
  $stmt = $pdo->prepare(
    "SELECT id, usuario_id, fecha_hora, num_personas
     FROM reservas
     WHERE restaurante_id = :restaurante_id"
  );

  $stmt->execute([':restaurante_id' => $restaurante_id]);
  echo json_encode($stmt->fetchAll());
  exit;
}

/*
=================================
POST → SOLO USUARIOS LOGUEADOS
=================================
*/
if ($method === 'POST') {

  if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Debes iniciar sesión']);
    exit;
  }

  $data = json_decode(file_get_contents("php://input"), true);

  $restaurante_id = $data['restaurante_id'] ?? null;
  $fecha_hora = $data['fecha_hora'] ?? null;
  $num_personas = $data['num_personas'] ?? null;

  if (!$restaurante_id || !$fecha_hora || !$num_personas) {
    echo json_encode(['error' => 'Datos incompletos']);
    exit;
  }

  $stmt = $pdo->prepare(
    "INSERT INTO reservas (usuario_id, restaurante_id, fecha_hora, num_personas)
     VALUES (:usuario_id, :restaurante_id, :fecha_hora, :num_personas)"
  );

  $stmt->execute([
    ':usuario_id' => $_SESSION['user_id'],
    ':restaurante_id' => $restaurante_id,
    ':fecha_hora' => $fecha_hora,
    ':num_personas' => $num_personas
  ]);

  echo json_encode(['mensaje' => 'Reserva creada correctamente']);
  exit;
}

echo json_encode(['error' => 'Método no permitido']);
