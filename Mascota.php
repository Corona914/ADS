<?php
// Mascota.php
class Mascota {
    private $conn;

    public function __construct($db_connection) {
        $this->conn = $db_connection;
    }

    /**
     * RF01 - Registrar un nuevo animal en la base de datos.
     */
    public function crear($nombre, $especie, $raza, $edad, $tamaño, $genero, $descripcion, $fecha_ingreso, $id_admin_registra) {
        $sql = "INSERT INTO mascotas (nombre, especie, raza, edad, tamaño, genero, descripcion, fecha_ingreso_refugio) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssissss", $nombre, $especie, $raza, $edad, $tamaño, $genero, $descripcion, $fecha_ingreso);
        
        if ($stmt->execute()) {
            $id_mascota = $this->conn->insert_id; // Obtenemos el ID de la mascota recién creada

            // Ahora registramos la acción en la tabla de relación
            $sql_rel = "INSERT INTO admin_registra_mascota (id_admin, id_mascota) VALUES (?, ?)";
            $stmt_rel = $this->conn->prepare($sql_rel);
            $stmt_rel->bind_param("ii", $id_admin_registra, $id_mascota);
            $stmt_rel->execute();

            return $id_mascota;
        }
        return false;
    }
    

    public function obtenerParaAdminDashboard() {
        // Usamos la consulta que selecciona todos los campos necesarios para editar
        $sql = "SELECT m.* FROM mascotas m ORDER BY m.id_mascota DESC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Lee todos los animales de la base de datos.
     */
  public function obtenerParaGaleria() {
    $sql = "SELECT 
                m.*, 
                mm.url_archivo AS foto_principal
            FROM 
                mascotas m
            LEFT JOIN 
                multimedia_mascotas mm ON m.id_mascota = mm.id_mascota AND mm.es_principal = TRUE
            -- LA CORRECCIÓN: Eliminamos el filtro de especie para mostrar perros, gatos, etc.
            WHERE m.estado = 'Disponible'
            ORDER BY 
                m.id_mascota DESC";
    
    $result = $this->conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}
    /**
     * RF08 - Modificar la información de un animal existente.
     */
    public function actualizar($id_mascota, $nombre, $especie, $raza, $edad, $tamaño, $genero, $descripcion, $estado) {
        $sql = "UPDATE mascotas SET nombre = ?, especie = ?, raza = ?, edad = ?, tamaño = ?, genero = ?, descripcion = ?, estado = ? WHERE id_mascota = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssissssi", $nombre, $especie, $raza, $edad, $tamaño, $genero, $descripcion, $estado, $id_mascota);
        return $stmt->execute();
    }

    /**
     * RF09 - Eliminar un registro de animal.
     * Gracias a ON DELETE CASCADE en la BD, se borrarán los registros relacionados.
     */
    public function eliminar($id_mascota) {
        $sql = "DELETE FROM mascotas WHERE id_mascota = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id_mascota);
        return $stmt->execute();
    }

    // --- Métodos para manejar las fotos ---
    public function agregarFoto($id_mascota, $url_foto, $es_principal = false, $id_admin) {
        // Inserta la foto en la tabla de multimedia
        $sql = "INSERT INTO multimedia_mascotas (id_mascota, tipo_archivo, url_archivo, es_principal) VALUES (?, 'Imagen', ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $es_principal_int = $es_principal ? 1 : 0;
        $stmt->bind_param("isi", $id_mascota, $url_foto, $es_principal_int);

        if ($stmt->execute()) {
            $id_multimedia = $this->conn->insert_id;
            // Registra qué admin subió la foto
            $sql_rel = "INSERT INTO admin_sube_multimedia (id_admin, id_multimedia) VALUES (?, ?)";
            $stmt_rel = $this->conn->prepare($sql_rel);
            $stmt_rel->bind_param("ii", $id_admin, $id_multimedia);
            return $stmt_rel->execute();
        }
        return false;
    }


    public function obtenerPorId($id_mascota) {
    $sql = "SELECT 
                m.*, 
                mm.url_archivo AS foto_principal
            FROM 
                mascotas m
            LEFT JOIN 
                multimedia_mascotas mm ON m.id_mascota = mm.id_mascota AND mm.es_principal = TRUE
            WHERE 
                m.id_mascota = ?
            LIMIT 1";
    
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("i", $id_mascota);
    $stmt->execute();
    $result = $stmt->get_result();
    $animal = $result->fetch_assoc();

    if ($animal && $animal['foto_principal']) {
        // Aseguramos la ruta correcta para la imagen
        $animal['foto_principal'] = 'uploads/mascotas/' . basename($animal['foto_principal']);
    }

    return $animal;
    }

}
?>