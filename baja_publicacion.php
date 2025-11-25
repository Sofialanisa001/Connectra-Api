<?php
error_reporting(0);
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');
require 'database_conexion.php';

$json = file_get_contents('php://input');
$data = json_decode($json, true);

if(isset($data['id_publicacion'])) {
    $id = $data['id_publicacion'];
    
    // Soft Delete: Cambiamos estado a ELIMINADO
    $sql = "UPDATE publicaciones SET estado = 'ELIMINADO', fecha_modificacion = NOW() WHERE id_publicacion = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo json_encode(["exito" => true, "mensaje" => "Publicación dada de baja"]);
    } else {
        echo json_encode(["exito" => false, "mensaje" => "Error SQL: " . $stmt->error]);
    }
    $stmt->close();
} else {
    echo json_encode(["exito" => false, "mensaje" => "Faltan datos"]);
}
$conn->close();
?>