<?php
// archivo: registrar_adopcion.php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Incluimos nuestras clases
require_once 'Database.php';
require_once 'Usuario.php';
require_once 'SolicitudAdopcion.php'; // ¡Importante incluir la nueva clase!

// --- 1. Validación de Datos ---
// Validamos que todos los datos necesarios del formulario hayan sido enviados.
if (
    !isset($_POST['id_mascota']) || empty($_POST['id_mascota']) ||
    !isset($_POST['nombre']) || empty($_POST['nombre']) ||
    !isset($_POST['email']) || empty($_POST['email']) ||
    !isset($_POST['telefono']) || empty($_POST['telefono']) ||
    !isset($_POST['direccion']) || empty($_POST['direccion']) ||
    !isset($_POST['motivo']) // La motivación puede estar vacía, pero debe existir
) {
    echo "<script>alert('Error: Faltan datos obligatorios para procesar la solicitud.'); history.back();</script>";
    exit(); // Detenemos el script si faltan datos.
}


// --- 2. Lógica de Negocio con Transacción ---
// Obtenemos la conexión a la base de datos
$db_instance = Database::getInstance();
$conn = $db_instance->getConnection();

// Iniciamos una transacción. Esto es crucial para la integridad de los datos.
// O se ejecutan todas las consultas con éxito, o no se ejecuta ninguna.
$conn->begin_transaction();

try {
    // --- Primero: Gestionar el Usuario ---
    $usuario = new Usuario($conn);
    $usuario->nombre = $_POST['nombre'];
    $usuario->correo = $_POST['email'];
    $usuario->telefono = $_POST['telefono'];
    $usuario->direccion = $_POST['direccion'];

    // Obtenemos el ID del usuario (ya sea existente o recién creado)
    $id_usuario = $usuario->obtenerOcrearId();

    if (!$id_usuario) {
        // Si no pudimos obtener un ID de usuario, algo salió mal.
        throw new Exception("Hubo un error al registrar o encontrar al usuario.");
    }

    // --- Segundo: Crear la Solicitud de Adopción ---
    $solicitud = new SolicitudAdopcion($conn);
    $solicitud->id_usuario = $id_usuario;
    $solicitud->id_mascota = (int)$_POST['id_mascota']; // Convertimos a entero por seguridad
    $solicitud->motivacion = $_POST['motivo'];

    // Intentamos crear la solicitud
    if (!$solicitud->crear()) {
        // Si la creación de la solicitud falla, lanzamos un error.
        throw new Exception("Hubo un error al registrar la solicitud de adopción.");
    }

    // --- Tercero: Confirmar la Transacción ---
    // Si llegamos hasta aquí, todo salió bien. Confirmamos los cambios en la BD.
    $conn->commit();

    // Enviamos una respuesta de éxito al usuario.
    echo "<script>
            alert('¡Gracias! Tu solicitud de adopción ha sido registrada con éxito. Te contactaremos pronto.'); 
            window.location.href='index.html';
          </script>";

} catch (Exception $e) {
    // --- Manejo de Errores ---
    // Si algo falló en cualquier punto del 'try', revertimos todos los cambios.
    $conn->rollback();

    // Mostramos un mensaje de error genérico al usuario y guardamos el error real para nosotros.
    // error_log($e->getMessage()); // Descomenta esta línea en producción para guardar errores en un archivo.
    echo "<script>
            alert('Lo sentimos, ocurrió un error inesperado al procesar tu solicitud. Por favor, inténtalo de nuevo.'); 
            history.back();
          </script>";
}

// El script termina aquí. La conexión a la BD se cerrará automáticamente.
?>