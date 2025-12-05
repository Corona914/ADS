<?php
// logout.php

session_start();

// Verificamos que la petición sea por POST para mayor seguridad
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // --- INICIO DE LA LÓGICA DE LOGOUT (DENTRO DEL IF) ---

    // 1. Eliminar todas las variables de sesión
    $_SESSION = array();

    // 2. Borrar la cookie de sesión del cliente (Mejora de robustez)
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }

    // 3. Finalmente, destruir la sesión en el servidor.
    session_destroy();

    // 4. Redirigir al formulario de login
    header("Location: subpaginas/Login_admin/login_admin.html?logout=success");
    exit();

    // --- FIN DE LA LÓGICA DE LOGOUT ---

} else {
    // Si alguien intenta acceder por GET, no cerramos la sesión,
    // simplemente lo redirigimos al panel para evitar ataques (CSRF).
    header("Location: dashboard.php");
    exit();
}
?>