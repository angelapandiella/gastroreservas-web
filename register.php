<?php
require_once 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $email = $_POST['email'] ?? '';
  $password = $_POST['password'] ?? '';
  $rol = $_POST['rol'] ?? 'cliente';

  $passwordHash = password_hash($password, PASSWORD_DEFAULT);

  $stmt = $pdo->prepare(
    "INSERT INTO usuarios (email, password, rol)
     VALUES (:email, :password, :rol)"
  );

  $stmt->execute([
    ':email' => $email,
    ':password' => $passwordHash,
    ':rol' => $rol
  ]);

  echo "Usuario registrado correctamente";
}
