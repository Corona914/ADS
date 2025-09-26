<?php
// classes/Administrador.php

class Administrador {
    private $conn;

    public function __construct($db_connection) {
        $this->conn = $db_connection;
    }

    /**
     * Busca un administrador por su correo y verifica su contraseña.
     * @param string $correo El correo del administrador.
     * @param string $contraseñaPlana La contraseña sin hashear enviada desde el formulario.
     * @return mixed Devuelve los datos del admin si el login es correcto, de lo contrario false.
     */
    public function login($correo, $contraseñaPlana) {
        // 1. Buscar al administrador por correo
        $admin = $this->findByEmail($correo);

        if ($admin) {
            // 2. Verificar si la contraseña coincide con el hash guardado en la BD
            if (password_verify($contraseñaPlana, $admin['contraseña'])) {
                // Contraseña correcta. Devolvemos los datos del admin.
                return $admin;
            }
        }
        
        // Si el correo no existe o la contraseña es incorrecta
        return false;
    }
    
    /**
     * Busca un admin por su correo. Método auxiliar.
     * @param string $correo
     * @return mixed Array con datos del admin si se encuentra, de lo contrario null.
     */
    private function findByEmail($correo) {
        $sql = "SELECT * FROM administradores WHERE correo = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
}
?>