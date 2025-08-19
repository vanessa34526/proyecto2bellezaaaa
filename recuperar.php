 <?php
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user) {
        $token = bin2hex(random_bytes(32));
        $expire = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $pdo->prepare("UPDATE usuarios SET reset_token = ?, token_expire = ? WHERE email = ?")
            ->execute([$token, $expire, $email]);
        $link = "http://localhost/reset.php?token=$token";
        echo "Enlace de recuperación: <a href='$link'>$link</a>";
        exit;
    } else {
        $error = "Correo no registrado.";
    }
}
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Recuperar Contraseña</title><link rel="stylesheet" href="styles.css"></head><body>
<div class="auth-container">
  <h2>Recuperar Contraseña</h2>
  <?php if (!empty($error)): ?><div class="error-message"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="POST">
    <label>Correo:</label><input type="email" name="email" required>
    <button type="submit" class="btn-rosa">Enviar enlace</button>
  </form>
  <p><a href="index.php">Iniciar sesión</a></p>
</div>
</body></html>