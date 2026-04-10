<?php
class Solicitud
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getAll()
    {
        $result = $this->conn->query("SELECT * FROM solicitudes");
        $solicitudes = [];
        while ($row = $result->fetch_assoc()) {
            $solicitudes[] = $row;
        }
        return $solicitudes;
    }

    public function rechazar($id)
    {

        $stmt = $this->conn->prepare(
            "UPDATE solicitudes SET estado = 'rechazada' WHERE id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

        $this->conn->next_result();

        return $this->getAll();

    }

    public function aprobar($id)
    {
        $stmt = $this->conn->prepare(
            "UPDATE solicitudes SET estado = 'aprobada' WHERE id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
    
        error_log("ID recibido en modelo: " . $id);
        
        if ($stmt->affected_rows === 0) {
            error_log("No se actualizó nada para ID: " . $id);
        }

        $success = $stmt->affected_rows > 0;

        $stmt->close();
        return $success;
    }

}