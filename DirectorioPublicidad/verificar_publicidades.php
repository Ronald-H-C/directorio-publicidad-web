<?php
include('Conexion.php');

// Verificar y actualizar el estado de las publicaciones
$sql = "UPDATE publicidades p
JOIN usuarios u ON p.usuario_id = u.id
SET p.fecha_expiracion = u.fecha_vencimiento
WHERE u.fecha_vencimiento < NOW() AND p.estado = 1";
$stmt = $pdo->prepare($sql);
$stmt->execute();

echo "Proceso de verificación y actualización de publicaciones ejecutado correctamente.";
