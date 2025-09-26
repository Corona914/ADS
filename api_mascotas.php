<?php
// api_mascotas.php
require_once 'Database.php';
require_once 'Mascota.php';

// Indicamos que la respuesta será en formato JSON
header('Content-Type: application/json');

$db = Database::getInstance()->getConnection();
$mascota_manager = new Mascota($db);

$lista_animales = $mascota_manager->obtenerParaGaleria();

// Filtramos solo los disponibles
$disponibles = [];
foreach ($lista_animales as $animal) {
    if ($animal['estado'] == 'Disponible') {
        $disponibles[] = $animal;
    }
}

// Imprimimos el resultado en formato JSON y terminamos el script
echo json_encode($disponibles);
exit();
?>