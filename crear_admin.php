<?php
// crear_admin.php
// !! IMPORTANTE: Borra este archivo después de usarlo !!

require_once 'Database.php';

// Datos de tu primer administrador
$nombre = "roberto";
$correo = "roberto@icloud.com"; // Usa tu correo
$contraseñaPlana = "admin54321"; // Elige una contraseña segura

// Hashear la contraseña
$contraseñaHashed = password_hash($contraseñaPlana, PASSWORD_DEFAULT);

// Obtener conexión a la BD
$conn = Database::getInstance()->getConnection();

// Preparar la consulta SQL
$sql = "INSERT INTO administradores (nombre, correo, contraseña) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $nombre, $correo, $contraseñaHashed);

if ($stmt->execute()) {
    echo "¡Administrador creado exitosamente!";
} else {
    echo "Error al crear el administrador: " . $stmt->error;
}
?>