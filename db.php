 <?php
$host = "sql111.infinityfree.com";
$dbname = "if0_39701452_usuarios";
$username = "if0_39701452";
$password = "pz794bnABeDAP5"; // Reemplaza esto con tu contraseña real

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Configurar errores PDO como excepciones
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Opcional: desactivar emulación de consultas preparadas
    $conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
} catch (PDOException $e) {
    die("Conexión fallida: " . $e->getMessage());
}
?>