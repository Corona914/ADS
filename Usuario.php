<?php
// archivo: Usuario.php

class Usuario {
    private $conn;
    
    // Propiedades del usuario
    public $nombre;
    public $correo;
    public $telefono;
    public $direccion;

    // El constructor recibe la conexión a la BD
    public function __construct($db_connection) {
        $this->conn = $db_connection;
    }

    /**
     * Busca un usuario por su correo electrónico.
     * @return array|null Devuelve los datos del usuario si lo encuentra, de lo contrario null.
     */
    public function findByEmail() {
        $sql = "SELECT * FROM usuarios WHERE correo = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $this->correo);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    /**
     * LA LÓGICA CLAVE: Obtiene el ID de un usuario existente por su email
     * o registra uno nuevo y devuelve su nuevo ID.
     * @return int|false Devuelve el ID del usuario (existente o nuevo) o false si hay un error.
     */
    public function obtenerOcrearId() {
        // Primero, buscamos si el usuario ya existe.
        $usuarioExistente = $this->findByEmail();
        
        if ($usuarioExistente) {
            // Si el usuario ya existe, devolvemos su ID.
            return $usuarioExistente['id_usuario'];
        }
        
        // Si no existe, procedemos a registrarlo.
        $sql = "INSERT INTO usuarios (nombre, correo, telefono, direccion) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        
        // Vinculamos los parámetros con las propiedades del objeto.
        $stmt->bind_param("ssss", $this->nombre, $this->correo, $this->telefono, $this->direccion);
        
        // Ejecutamos la inserción
        if ($stmt->execute()) {
            // Si la inserción fue exitosa, devolvemos el ID del nuevo usuario creado.
            return $this->conn->insert_id;
        }
        
        // Si hubo un error en la inserción, devolvemos false.
        return false;
    }
}
?>