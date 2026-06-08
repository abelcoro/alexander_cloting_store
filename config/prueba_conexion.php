<?php
/** Prueba rápida de conexión PDO a la base de datos. */
require __DIR__ . '/conexion.php';
echo "Conexión exitosa a la base de datos 'tienda_alexander'.\n";
$total = $pdo->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();
echo "Usuarios registrados: $total\n";
