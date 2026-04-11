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
        $result = $this->conn->query("CALL sp_listar_solicitudes_detalladas");
        //En la DB puse el query del sp que uso aqui
        $solicitudes = [];
        while ($row = $result->fetch_assoc()) {
            $solicitudes[] = $row;
        }
        return $solicitudes;
    }

     public function rechazar($id_solicitud)
    {
        $stmt = $this->conn->prepare(
            "UPDATE solicitudes SET estado = 'rechazada' WHERE id = ?"
        );
        $stmt->bind_param("i", $id_solicitud);
        $stmt->execute();
    
        error_log("ID recibido en modelo: " . $id_solicitud);
        
        if ($stmt->affected_rows === 0) {
            error_log("No se actualizó nada para ID: " . $id_solicitud);
        }

        $success = $stmt->affected_rows > 0;

        $stmt->close();
        return $success;
    }

    public function aprobar($id_solicitud)
    {
        $stmt = $this->conn->prepare(
            "UPDATE solicitudes SET estado = 'aprobada' WHERE id = ?"
        );
        $stmt->bind_param("i", $id_solicitud);
        $stmt->execute();
    
        error_log("ID recibido en modelo: " . $id_solicitud);
        
        if ($stmt->affected_rows === 0) {
            error_log("No se actualizó nada para ID: " . $id_solicitud);
        }

        $success = $stmt->affected_rows > 0;

        $stmt->close();
        return $success;
    }

    public function solicitar($tallerId, $usuarioId)
    {
        error_log("tallerId: " . $tallerId . " | usuarioId: " . $usuarioId);

        $stmt = $this->conn->prepare(
            "INSERT INTO solicitudes (taller_id, usuario_id) VALUES (?, ?)"
        );
        $stmt->bind_param("ii", $tallerId, $usuarioId);
        $stmt->execute();
    
        error_log("ID recibido en modelo: " . $usuarioId ." | ". $tallerId);
        
        if ($stmt->affected_rows === 0) {
            error_log("No se actualizó nada para ID: " . $usuarioId ." | ". $tallerId);
        }

        $success = $stmt->affected_rows > 0;

        $stmt->close();
        return $success;
    }

}