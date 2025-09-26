<?php
// gestionar_mensaje.php
header('Content-Type: application/json');

require_once 'auth_check.php'; // Seguridad: Solo para administradores autenticados
require_once 'Database.php';
require_once 'MensajeContacto.php';

$response = ['status' => 'error', 'message' => 'Acción no válida o datos insuficientes.'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    
    $db = Database::getInstance()->getConnection();
    $mensaje_manager = new MensajeContacto($db);

    if ($_POST['action'] === 'marcar_leido' && isset($_POST['id_mensaje'])) {
        
        $id_mensaje = (int)$_POST['id_mensaje'];

        if ($mensaje_manager->marcarComoLeido($id_mensaje)) {
            $response = ['status' => 'success', 'message' => 'Mensaje marcado como leído.'];
        } else {
            $response['message'] = 'Error al actualizar el estado en la base de datos.';
        }
    }
}

echo json_encode($response);
exit();
?>