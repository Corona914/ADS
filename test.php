<?php
// test_raw.php

$servername = "localhost";
$username = "root";
$password = ""; // Asegúrate que esta sea tu contraseña real (en XAMPP suele estar vacía)
$dbname = "puppyFeliz";

// Crear conexión estilo MySQLi
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
  die("<h2 style='color:red'>Conexión Fallida: " . $conn->connect_error . "</h2>");
}
echo "<h2 style='color:green'>Conexión Exitosa (Modo Directo)</h2>";
echo "Base de datos seleccionada: " . $dbname;

$conn->close();
?>