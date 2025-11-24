<?php
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json; charset=utf-8');
require 'database_conexion.php';

if (isset($_GET['id_usuario'])) {
    $id_usuario = $_GET['id_usuario'];

    $sql = "SELECT id_publicacion FROM favoritos WHERE id_usuario = ? AND estado = 'ACTIVO'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_usuario);
    
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        $favoritos = [];
        
        while ($row = $result->fetch_assoc()) {
            $favoritos[] = $row; 
        }
        
        echo json_encode([
            "exito" => true, 
            "datos" => $favoritos
        ]);
    } else {
        echo json_encode(["exito" => false, "mensaje" => "Error SQL"]);
    }
    $stmt->close();
} else {
    echo json_encode(["exito" => false, "mensaje" => "Faltan datos"]);
}
$conn->close();
?>