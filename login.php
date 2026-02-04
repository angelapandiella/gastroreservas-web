<?php
session_start();
require_once 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $email = $_POST['email'] ?? '';
  $password = $_POST['password'] ?? '';

  $stmt = $pdo->prepare(
    "SELECT id, password, rol FROM usuarios WHERE email = :email"
  );
  $stmt->execute([':email' => $email]);

  $usuario = $stmt->fetch();

  if ($usuario && password_verify($password, $usuario['password'])) {

    $_SESSION['user_id'] = $usuario['id'];
    $_SESSION['rol'] = $usuario['rol'];

    echo "Login correcto";

  } else {
    echo "Credenciales incorrectas";
  }
}
