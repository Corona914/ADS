<?php
// archivo: procesar_contacto.php

// Incluimos la clase para la conexión a la base de datos
require_once 'Database.php';

// 1. Verificar que los datos se envían por POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 2. Validar que los campos requeridos no estén vacíos
    if (empty($_POST['nombre']) || empty($_POST['email']) || empty($_POST['mensaje'])) {
        echo "<script>alert('Por favor, completa los campos obligatorios (*).'); history.back();</script>";
        exit();
    }

    // 3. Recolectar y limpiar los datos del formulario
    $nombre = strip_tags($_POST['nombre']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $asunto = strip_tags($_POST['asunto']);
    $mensaje = strip_tags($_POST['mensaje']);

    // 4. Conectarse a la base de datos y preparar la inserción
    try {
        $db = Database::getInstance()->getConnection();

        $sql = "INSERT INTO mensajes_contacto (nombre, email, asunto, mensaje) VALUES (?, ?, ?, ?)";
        
        $stmt = $db->prepare($sql);
        
        // Usamos sentencias preparadas para máxima seguridad
        $stmt->bind_param("ssss", $nombre, $email, $asunto, $mensaje);

        // 5. Ejecutar y dar retroalimentación al usuario
        if ($stmt->execute()) {
            echo "<script>
                    alert('¡Gracias por tu mensaje! Nos pondremos en contacto contigo pronto.'); 
                    window.location.href='subpaginas/Contacto/contacto.html';
                  </script>";
        } else {
            throw new Exception("Error al guardar el mensaje.");
        }

    } catch (Exception $e) {
        // En un sistema real, aquí registraríamos el error en un archivo de logs
        // error_log($e->getMessage());
        echo "<script>
                alert('Lo sentimos, ocurrió un error al enviar tu mensaje. Por favor, inténtalo más tarde.'); 
                history.back();
              </script>";
    }

} else {
    // Si alguien intenta acceder al script directamente, lo redirigimos
    header("Location: subpaginas/Contacto/contacto.html");
    exit();
}
?>