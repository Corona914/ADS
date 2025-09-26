<?php
// login_admin.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ¡La función más importante! Debe ir al principio de CUALQUIER archivo que use sesiones.
session_start();

require_once 'Database.php';
require_once 'Administrador.php';


// Verificar que se enviaron datos por POST
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email']) && isset($_POST['password'])) {
    
    $conn = Database::getInstance()->getConnection();
    $admin = new Administrador($conn);
    
    // Intentar iniciar sesión
    $adminData = $admin->login($_POST['email'], $_POST['password']);
    
    if ($adminData) {
        // ¡Login exitoso! Guardamos los datos en la sesión.
        $_SESSION['admin_id'] = $adminData['id_admin'];
        $_SESSION['admin_nombre'] = $adminData['nombre'];
        
        // Redirigir al panel de administración (dashboard)
        header("Location: dashboard.php");
        exit(); // Es importante terminar el script después de una redirección
    } else {
        // Error de login, redirigir de vuelta al formulario con un mensaje
        header("Location: subpaginas/Login_admin/login_admin.html");
        exit();
    }
} else {
    // Si alguien intenta acceder al script directamente, lo redirigimos
    header("Location: subpaginas/Login_admin/login_admin.html");
    exit();
}
?>