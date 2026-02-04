<?php
session_start();

if (!isset($_SESSION['user_id'])) {
  echo "Acceso no autorizado";
  exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
</head>
<body>

<?php if ($_SESSION['rol'] === 'admin'): ?>
  <h1>Panel de Admin</h1>
  <p>Gestión de restaurantes y reservas.</p>
<?php else: ?>
  <h1>Panel de Cliente</h1>
  <p>Consulta y realiza tus reservas.</p>
<?php endif; ?>

</body>
</html>
