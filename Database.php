<?php
// archivo: Database.php

class Database {
    private static $instance = null;
    private $conn;

    private $servername = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "puppyFeliz";

    // El constructor es privado para prevenir la creación de nuevas instancias con 'new'
    private function __construct() {
        $this->conn = new mysqli($this->servername, $this->username, $this->password, $this->dbname);

        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
    }

    // El método estático que controla el acceso a la instancia.
    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    // Método para obtener el objeto de conexión y usarlo en otras clases.
    public function getConnection() {
        return $this->conn;
    }
}
?>