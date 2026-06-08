<?php
/**
 * Restablece la contraseña del administrador a 'admin123'.
 * Útil si el hash de la base quedó desactualizado.
 */
require __DIR__ . '/conexion.php';
$hash = password_hash('admin123', PASSWORD_BCRYPT);
$stmt = $pdo->prepare("UPDATE usuarios SET contrasena = ? WHERE correo = 'admin@tienda.com'");
$stmt->execute([$hash]);
echo "Contraseña del administrador actualizada a 'admin123'.\n";
