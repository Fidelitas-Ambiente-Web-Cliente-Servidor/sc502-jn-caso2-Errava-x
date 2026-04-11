<?php
class Taller
{

    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getAll()
    {
        $result = $this->conn->query("SELECT * FROM talleres ORDER BY nombre");
        $talleres = [];
        while ($row = $result->fetch_assoc()) {
            $talleres[] = $row;
        }
        return $talleres;
    }

    public function getAllDisponibles()
    {
        $sql = "SELECT * FROM talleres WHERE cupo_disponible > 0";

        $result = $this->conn->query($sql);

        $talleres = [];

        while ($row = $result->fetch_assoc()) {
            $talleres[] = $row;
        }

        return $talleres;
    }

    public function getById($id)
    {

    }

    public function descontarCupo($tallerId)
    {
        error_log("tallerId: " . $tallerId);
       $stmt = $this->conn->prepare(
            "UPDATE talleres SET cupo_disponible = (cupo_disponible - 1)
             WHERE id = ? AND cupo_disponible > 0"
        );
        $stmt->bind_param("i", $tallerId);
        $stmt->execute();
        
        
        $success = $stmt->affected_rows > 0;
        return $success;
    }

    public function sumarCupo($tallerId)
    {
        error_log("tallerId: " . $tallerId);
       $stmt = $this->conn->prepare(
            "UPDATE talleres SET cupo_disponible = (cupo_disponible + 1)
             WHERE id = ? AND cupo_disponible < cupo_maximo"
        );
        $stmt->bind_param("i", $tallerId);
        $stmt->execute();
        
        
        $success = $stmt->affected_rows > 0;
        return $success;
    }
}
