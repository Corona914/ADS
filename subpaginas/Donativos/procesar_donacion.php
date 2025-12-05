<?php
// Incluir archivos necesarios
require_once 'config/Database.php';
require_once 'models/Donacion.php';

// Verificar si es una petición POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener conexión a la base de datos
    $database = new Database();
    $db = $database->getConnection();

    // Crear objeto donación
    $donacion = new Donacion($db);

    // Procesar el archivo subido
    if(isset($_FILES['donationReceipt'])) {
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES["donationReceipt"]["name"], PATHINFO_EXTENSION));
        $new_filename = uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $new_filename;

        // Verificar si el archivo es una imagen o PDF
        $allowed_types = array('jpg', 'jpeg', 'png', 'pdf');
        if(in_array($file_extension, $allowed_types)) {
            if(move_uploaded_file($_FILES["donationReceipt"]["tmp_name"], $target_file)) {
                $donacion->comprobante = $target_file;
            } else {
                echo json_encode(array("message" => "Error al subir el archivo."));
                exit();
            }
        } else {
            echo json_encode(array("message" => "Solo se permiten archivos JPG, JPEG, PNG y PDF."));
            exit();
        }
    }

    // Obtener y asignar datos del formulario
    $donacion->nombre = $_POST['donorName'];
    $donacion->comentario = $_POST['donorComment'];

    // Crear la donación
    if($donacion->crear()) {
        echo json_encode(array("message" => "¡Gracias por tu donación! Hemos recibido tu comprobante."));
    } else {
        echo json_encode(array("message" => "No se pudo procesar la donación."));
    }
} else {
    echo json_encode(array("message" => "Método no permitido."));
}
?> 