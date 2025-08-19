 <?php
session_start();

// Valores de ejemplo: normalmente se verifican en una base de datos.
$credenciales = [
  'usuario1' => 'contraseña123',
  'beautyqueen' => 'rosadelamoda'
];

$usuario = $_POST['username'] ?? '';
$clave = $_POST['password'] ?? '';

if (isset($credenciales[$usuario]) && $credenciales[$usuario] === $clave) {
  $_SESSION['username'] = $usuario;
  header('Location: dashboard.php');
  exit;
} else {
  $_SESSION['login_error'] = 'Usuario o contraseña incorrectos. Intenta de nuevo.';
  header('Location: login.php');
  exit;
}