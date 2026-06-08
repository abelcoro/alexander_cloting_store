<?php
// Script de diagnóstico — eliminar después de usar
$cfg = ['host'=>'localhost','db'=>'tienda_alexander','user'=>'root','pass'=>'','charset'=>'utf8mb4'];

try {
    $pdo = new PDO("mysql:host={$cfg['host']};dbname={$cfg['db']};charset={$cfg['charset']}", $cfg['user'], $cfg['pass'],
        [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
    echo "<p style='color:green'>✔ Conexión BD OK</p>";
} catch (PDOException $e) {
    die("<p style='color:red'>✘ Error BD: " . $e->getMessage() . "</p>");
}

$correo = 'admin@tienda.com';
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE correo = ?");
$stmt->execute([$correo]);
$u = $stmt->fetch();

if (!$u) {
    echo "<p style='color:red'>✘ Usuario '$correo' NO existe en la BD</p>";
} else {
    echo "<p style='color:green'>✔ Usuario encontrado: id={$u['id_usuario']} nombre={$u['nombre']} id_rol={$u['id_rol']}</p>";

    $pass_guardada = $u['contrasena'];
    $esHash = str_starts_with($pass_guardada, '$2y$') || str_starts_with($pass_guardada, '$2a$');
    echo "<p>Contraseña en BD: <code>" . htmlspecialchars(substr($pass_guardada, 0, 30)) . "...</code> — " .
         ($esHash ? "<span style='color:green'>✔ Es hash bcrypt</span>" : "<span style='color:red'>✘ Es TEXTO PLANO (fix_passwords.php no se ejecutó)</span>") . "</p>";

    if ($esHash) {
        $ok = password_verify('admin123', $pass_guardada);
        echo "<p>password_verify('admin123'): " . ($ok ? "<span style='color:green'>✔ CORRECTO</span>" : "<span style='color:red'>✘ FALLA — la contraseña original no era admin123</span>") . "</p>";
    }

    echo "<p>id_rol = {$u['id_rol']} — " . (in_array((int)$u['id_rol'], [1,2]) ? "<span style='color:green'>✔ Tiene acceso al panel</span>" : "<span style='color:red'>✘ Rol sin acceso al panel</span>") . "</p>";
}

// Test ruta API
$url = 'http://localhost/alexander_cloting_store/panel/backend/index.php/auth/login';
$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode(['correo'=>'admin@tienda.com','contrasena'=>'admin123']),
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
]);
$resp = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
echo "<p>Prueba directa POST /auth/login → HTTP $code: <code>" . htmlspecialchars($resp) . "</code></p>";
?>
