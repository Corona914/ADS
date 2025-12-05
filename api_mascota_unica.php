<?php
// api_mascota_unica.php
require_once 'Database.php';
require_once 'Mascota.php';

header('Content-Type: application/json');

// Validamos que nos hayan pasado un ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo json_encode(['error' => 'ID de mascota no válido o no proporcionado.']);
    exit();
}

$id_mascota = (int)$_GET['id'];

$db = Database::getInstance()->getConnection();
$mascota_manager = new Mascota($db);

$animal = $mascota_manager->obtenerPorId($id_mascota);

if ($animal) {
    echo json_encode($animal);
} else {
    echo json_encode(['error' => 'Mascota no encontrada.']);
}
exit();
?>