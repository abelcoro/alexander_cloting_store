<?php
/**
 * Script temporal — hashea las contraseñas en texto plano de la tabla usuarios.
 * ELIMINA este archivo después de usarlo.
 */
$cfg = [
    'host'    => 'localhost',
    'db'      => 'tienda_alexander',
    'user'    => 'root',
    'pass'    => '',
    'charset' => 'utf8mb4',
];

try {
    $pdo = new PDO(
        "mysql:host={$cfg['host']};dbname={$cfg['db']};charset={$cfg['charset']}",
        $cfg['user'],
        $cfg['pass'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    die('No se pudo conectar: ' . $e->getMessage());
}

$usuarios = $pdo->query("SELECT id_usuario, nombre, correo, contrasena FROM usuarios")->fetchAll();

$actualizados = [];
$omitidos     = [];

foreach ($usuarios as $u) {
    // Si ya tiene hash bcrypt, omitir
    if (str_starts_with($u['contrasena'], '$2y$') || str_starts_with($u['contrasena'], '$2a$')) {
        $omitidos[] = $u['nombre'] . ' (' . $u['correo'] . ')';
        continue;
    }

    $hash = password_hash($u['contrasena'], PASSWORD_BCRYPT);
    $stmt = $pdo->prepare("UPDATE usuarios SET contrasena = ? WHERE id_usuario = ?");
    $stmt->execute([$hash, $u['id_usuario']]);
    $actualizados[] = $u['nombre'] . ' (' . $u['correo'] . ') — contraseña: ' . $u['contrasena'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Fix Passwords</title>
<style>body{font-family:sans-serif;padding:2rem;max-width:700px;margin:auto}
h2{color:#16a34a}.warn{color:#b91c1c;font-weight:bold}</style></head>
<body>
<h2>Contraseñas actualizadas correctamente</h2>
<?php if ($actualizados): ?>
<p>Los siguientes usuarios ahora tienen contraseña hasheada (usa la contraseña original para entrar):</p>
<ul><?php foreach ($actualizados as $u): ?><li><?= htmlspecialchars($u) ?></li><?php endforeach ?></ul>
<?php else: ?>
<p>No había contraseñas en texto plano.</p>
<?php endif ?>
<?php if ($omitidos): ?>
<p>Omitidos (ya tenían hash): <?= htmlspecialchars(implode(', ', $omitidos)) ?></p>
<?php endif ?>
<p class="warn">IMPORTANTE: Elimina este archivo ahora que ya lo usaste.<br>
<code>Ruta: <?= __FILE__ ?></code></p>
</body>
</html>
