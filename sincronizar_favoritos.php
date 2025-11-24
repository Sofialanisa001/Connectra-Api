<?php

error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json; charset=utf-8');
require 'database_conexion.php';

$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (is_array($data)) {
    $respuestas = [];

    $sql = "CALL sp_sincronizar_favorito(?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        foreach ($data as $fav) {
            $id_usuario = $fav['id_usuario'];
            $id_publicacion = $fav['id_publicacion'];
            $estado = $fav['estado']; // "ACTIVO" o "INACTIVO"

            $stmt->bind_param("iis", $id_usuario, $id_publicacion, $estado);
            
            if ($stmt->execute()) {
                $respuestas[] = ["id_publicacion" => $id_publicacion, "status" => "OK"];
                while ($conn->next_result()) {;} 
            } else {
                $respuestas[] = ["id_publicacion" => $id_publicacion, "status" => "ERROR", "msg" => $stmt->error];
            }
        }
        $stmt->close();
        echo json_encode(["exito" => true, "resultados" => $respuestas]);
    } else {
        echo json_encode(["exito" => false, "mensaje" => "Error prepare: " . $conn->error]);
    }
} else {
    echo json_encode(["exito" => false, "mensaje" => "Datos inválidos (se esperaba array)"]);
}
$conn->close();
?>