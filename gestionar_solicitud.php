<?php
// gestionar_solicitud.php
header('Content-Type: application/json');

require_once 'auth_check.php'; // Seguridad: Solo admins autenticados
require_once 'Database.php';
require_once 'SolicitudAdopcion.php';

$response = ['status' => 'error', 'message' => 'Acción no válida.'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    
    $db = Database::getInstance()->getConnection();
    $solicitud_manager = new SolicitudAdopcion($db);

    // Lógica para ACTUALIZAR
    if ($_POST['action'] === 'actualizar_estado' && isset($_POST['id_solicitud']) && isset($_POST['nuevo_estado'])) {
        
        $id_solicitud = (int)$_POST['id_solicitud'];
        $nuevo_estado = $_POST['nuevo_estado'];

        if ($solicitud_manager->actualizarEstado($id_solicitud, $nuevo_estado)) {
            $response = ['status' => 'success', 'message' => 'Estado de la solicitud actualizado correctamente.'];
        } else {
            $response['message'] = 'Error al actualizar el estado en la base de datos.';
        }

    // NUEVA LÓGICA PARA ELIMINAR
    } elseif ($_POST['action'] === 'eliminar' && isset($_POST['id_solicitud'])) {

        $id_solicitud = (int)$_POST['id_solicitud'];

        if ($solicitud_manager->eliminar($id_solicitud)) {
            $response = ['status' => 'success', 'message' => 'Solicitud eliminada correctamente.'];
        } else {
            $response['message'] = 'Error al eliminar la solicitud de la base de datos.';
        }
    }
}

echo json_encode($response);
exit();
?>