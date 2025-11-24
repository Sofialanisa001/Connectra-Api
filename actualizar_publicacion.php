<?php
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json; charset=utf-8');
require 'database_conexion.php';

$json = file_get_contents('php://input');
$data = json_decode($json, true);

if(isset($data['id_publicacion']) && isset($data['id_usuario']) && isset($data['titulo'])) {

    $id_pub = $data['id_publicacion'];
    $id_usu = $data['id_usuario'];
    $titulo = $data['titulo'];
    $desc   = isset($data['descripcion']) ? $data['descripcion'] : "";
    $estado = $data['estado']; 
    $fecha  = $data['fecha_modificacion'];

    $sql = "CALL sp_actualizar_publicacion_feed(?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("iissss", $id_pub, $id_usu, $titulo, $desc, $estado, $fecha);
        
        if ($stmt->execute()) {
            $res = $stmt->get_result();
            $row = $res->fetch_assoc();
            
            if ($row['existe'] > 0) {
                echo json_encode(["exito" => true, "mensaje" => "Publicacion actualizada correctamente"]);
            } else {
                echo json_encode(["exito" => false, "mensaje" => "Publicación no encontrada o no autorizada"]);
            }
        } else {
            echo json_encode(["exito" => false, "mensaje" => "Error SP: " . $stmt->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(["exito" => false, "mensaje" => "Error prepare: " . $conn->error]);
    }

} else {
    echo json_encode(["exito" => false, "mensaje" => "Faltan datos"]);
}
$conn->close();
?>