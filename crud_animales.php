<?php
// crud_animales.php
require_once 'auth_check.php'; // Protegemos el acceso solo para admins logueados
require_once 'Database.php';
require_once 'Mascota.php';

header('Content-Type: application/json'); // Responderemos en formato JSON

$conn = Database::getInstance()->getConnection();
$mascota_handler = new Mascota($conn);
$id_admin_actual = $_SESSION['admin_id']; // ID del admin que realiza la acción

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$response = ['status' => 'error', 'message' => 'Acción no válida.'];

switch ($action) {
    case 'crear':
        // RF01
        $id_mascota_creada = $mascota_handler->crear(
            $_POST['nombre'], $_POST['especie'], $_POST['raza'], $_POST['edad'],
            $_POST['tamaño'], $_POST['genero'], $_POST['descripcion'], $_POST['fecha_ingreso'],
            $id_admin_actual
        );

        if ($id_mascota_creada) {
            // Manejo de la subida de FOTOGRAFÍA
            if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
                $upload_dir = 'uploads/mascotas/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                $file_name = $id_mascota_creada . '_' . time() . '_' . basename($_FILES['foto']['name']);
                $target_file = $upload_dir . $file_name;

                if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
                    // Guardar la URL en la BD
                    $mascota_handler->agregarFoto($id_mascota_creada, $target_file, true, $id_admin_actual);
                    $response = ['status' => 'success', 'message' => 'Animal registrado con foto exitosamente.'];
                } else {
                    $response = ['status' => 'warning', 'message' => 'Animal registrado, pero la foto no pudo subirse.'];
                }
            } else {
                $response = ['status' => 'success', 'message' => 'Animal registrado sin foto exitosamente.'];
            }
        } else {
            $response['message'] = 'Error al registrar el animal.';
        }
        break;

    case 'actualizar':
        // RF08
        if ($mascota_handler->actualizar(
            $_POST['id_mascota'], $_POST['nombre'], $_POST['especie'], $_POST['raza'],
            $_POST['edad'], $_POST['tamaño'], $_POST['genero'], $_POST['descripcion'], $_POST['estado']
        )) {
            $response = ['status' => 'success', 'message' => 'Información actualizada correctamente.'];
        } else {
            $response['message'] = 'Error al actualizar la información.';
        }
        break;

    case 'eliminar':
        // RF09
        if ($mascota_handler->eliminar($_POST['id_mascota'])) {
            $response = ['status' => 'success', 'message' => 'Registro eliminado correctamente.'];
        } else {
            $response['message'] = 'Error al eliminar el registro.';
        }
        break;
}

echo json_encode($response);
?>