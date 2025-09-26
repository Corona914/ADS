<?php
// archivo: SolicitudAdopcion.php

class SolicitudAdopcion {
    private $conn;

    // Propiedades de la solicitud
    public $id_usuario;
    public $id_mascota;
    public $motivacion;

    /**
     * El constructor recibe la conexión a la BD
     * @param PDO $db_connection
     */
    public function __construct($db_connection) {
        $this->conn = $db_connection;
    }

    /**
     * Crea un nuevo registro de solicitud de adopción en la base de datos.
     * @return bool Devuelve true si fue exitoso, false si hubo un error.
     */
    public function crear() {
        // Preparamos la consulta SQL para insertar en la tabla de solicitudes.
        $sql = "INSERT INTO solicitudes_adopcion (id_usuario, id_mascota, motivacion, fecha_solicitud, estado_solicitud) 
                VALUES (?, ?, ?, NOW(), 'Pendiente')";
        
        $stmt = $this->conn->prepare($sql);
        
        // Verificamos que los datos necesarios no estén vacíos.
        if (empty($this->id_usuario) || empty($this->id_mascota)) {
            return false;
        }

        // Vinculamos los parámetros para evitar inyección SQL.
        // i -> integer (entero)
        // s -> string (cadena)
        $stmt->bind_param("iis", $this->id_usuario, $this->id_mascota, $this->motivacion);
        
        // Ejecutamos la consulta y devolvemos el resultado (true si tiene éxito, false si falla).
        return $stmt->execute();
    }

    public function obtenerTodasConDetalles() {
        $sql = "SELECT 
                    sa.id_solicitud, 
                    sa.fecha_solicitud, 
                    sa.estado_solicitud, 
                    sa.motivacion,
                    u.nombre AS nombre_usuario, 
                    u.correo AS correo_usuario,
                    m.nombre AS nombre_mascota
                FROM 
                    solicitudes_adopcion sa
                JOIN 
                    usuarios u ON sa.id_usuario = u.id_usuario
                JOIN 
                    mascotas m ON sa.id_mascota = m.id_mascota
                ORDER BY 
                    sa.fecha_solicitud DESC";
        
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function actualizarEstado($id_solicitud, $nuevo_estado) {
        // Lista de estados válidos para asegurar la integridad de los datos
        $estados_validos = ['Pendiente', 'Aprobada', 'Rechazada', 'En Entrevista', 'Lista de Espera', 'Cancelada'];
        if (!in_array($nuevo_estado, $estados_validos)) {
            return false; // Estado no válido
        }

        $sql = "UPDATE solicitudes_adopcion SET estado_solicitud = ? WHERE id_solicitud = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $nuevo_estado, $id_solicitud);
        return $stmt->execute();
    }

    
      public function eliminar($id_solicitud) {
        $sql = "DELETE FROM solicitudes_adopcion WHERE id_solicitud = ?";
        $stmt = $this->conn->prepare($sql);
        
        // Verificamos si la preparación de la consulta falló
        if ($stmt === false) {
            // Idealmente, aquí se registraría el error.
            // error_log('Prepare failed: ' . $this->conn->error);
            return false;
        }
        
        $stmt->bind_param("i", $id_solicitud);
        return $stmt->execute();
    }

}
?>