<?php
// archivo: MensajeContacto.php

class MensajeContacto {
    private $conn;

    /**
     * El constructor recibe la conexión a la BD
     * @param PDO $db_connection
     */
    public function __construct($db_connection) {
        $this->conn = $db_connection;
    }

    /**
     * Obtiene todos los mensajes de la tabla, ordenados por los más recientes primero.
     * @return array Un array con todos los mensajes.
     */
    public function obtenerTodos() {
        $sql = "SELECT * FROM mensajes_contacto ORDER BY fecha_envio DESC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Cambia el estado de un mensaje a 'leído' (leido = TRUE).
     * @param int $id_mensaje El ID del mensaje a marcar.
     * @return bool True si la actualización fue exitosa, false en caso contrario.
     */
    public function marcarComoLeido($id_mensaje) {
        $sql = "UPDATE mensajes_contacto SET leido = TRUE WHERE id_mensaje = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id_mensaje);
        return $stmt->execute();
    }
}
?>