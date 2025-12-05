<?php
// login_admin.php
session_start();
require_once 'Database.php';
require_once 'Administrador.php'; // Asegúrate que la ruta sea correcta

// 1. Recibir datos
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // 2. Conectar y Validar
    try {
        $conn = Database::getInstance()->getConnection();
        $admin = new Administrador($conn);
        $adminData = $admin->login($email, $password);

        if ($adminData) {
            // --- LOGIN EXITOSO ---
            $_SESSION['admin_id'] = $adminData['id_admin'];
            $_SESSION['admin_nombre'] = $adminData['nombre'];
            $_SESSION['loggedin'] = true;

            // IMPORTANTE: Aquí es donde debes poner LA RUTA REAL de tu dashboard.
            // Si dashboard.php está en la misma carpeta que este archivo login_admin.php:
            header("Location: dashboard.php");
            
            // SI dashboard.php está dentro de subpaginas/Panel/:
            // header("Location: subpaginas/Panel/dashboard.php");
            exit();

        } else {
            // --- LOGIN FALLIDO ---
            // Redirigir de vuelta al login con un error en la URL
            header("Location: subpaginas/Login_admin/login_admin.html?error=1");
            exit();
        }

    } catch (Exception $e) {
        echo "Error del sistema: " . $e->getMessage();
    }
}
?>