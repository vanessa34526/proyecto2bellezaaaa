 <?php
require 'db.php';
$token = $_GET['token'] ?? '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    $token = $_POST['token'];
    $stmt = $pdo->prepare("UPDATE usuarios SET password = ?, reset_token = NULL, token_expire = NULL WHERE reset_token = ? AND token_expire > NOW()");
    $stmt->execute([$newPass, $token]);
    if ($stmt->rowCount()) {
        echo "Contraseña actualizada. <a href='index.php'>Iniciar sesión</a>";
    } else {
        echo "Enlace inválido o expirado.";
    }
    exit;
}
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Restablecer Contraseña</title><link rel="stylesheet" href="styles.css"></head><body>
<div class="auth-container">
  <h2>Restablecer Contraseña</h2>
  <form method="POST">
    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
    <label>Nueva contraseña:</label><input type="password" name="new_password" required>
    <button type="submit" class="btn-rosa">Guardar nueva contraseña</button>
  </form>
</div>
</body></html>