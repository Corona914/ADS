<?php
class Donacion {
    private $conn;
    private $table_name = "donaciones";

    public $id;
    public $nombre;
    public $comentario;
    public $comprobante;
    public $fecha;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function crear() {
        $query = "INSERT INTO " . $this->table_name . "
                (nombre, comentario, comprobante, fecha)
                VALUES
                (:nombre, :comentario, :comprobante, :fecha)";

        $stmt = $this->conn->prepare($query);

        // Sanitizar datos
        $this->nombre = htmlspecialchars(strip_tags($this->nombre));
        $this->comentario = htmlspecialchars(strip_tags($this->comentario));
        $this->comprobante = htmlspecialchars(strip_tags($this->comprobante));
        $this->fecha = date('Y-m-d H:i:s');

        // Vincular valores
        $stmt->bindParam(":nombre", $this->nombre);
        $stmt->bindParam(":comentario", $this->comentario);
        $stmt->bindParam(":comprobante", $this->comprobante);
        $stmt->bindParam(":fecha", $this->fecha);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?> 