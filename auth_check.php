<?php
// auth_check.php

session_start();

// INICIO DE LA MEJORA: Instrucciones para no cachear esta página
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1.
header("Pragma: no-cache"); // HTTP 1.0.
header("Expires: 0"); // Proxies.

// Si la variable de sesión 'admin_id' no existe, significa que no ha iniciado sesión.
if (!isset($_SESSION['admin_id'])) {
    // Redirigir al formulario de login
    header("Location: subpaginas/Login_admin/login_admin.html?error=auth");
    exit();
}
?>