<?php
header('Content-Type: application/json; charset=utf-8');
require 'database_conexion.php';

$response = array();
$response["comentarios"] = array();

$publicacion_id = isset($_GET["publicacion_id"]) ? intval($_GET["publicacion_id"]) : 0;

$sql = "CALL sp_obtener_comentarios($publicacion_id)";
$result = $conn->query($sql);

if ($result) {
    $comentarios = $result->fetch_all(MYSQLI_ASSOC);
    $result->close();
    $conn->next_result(); 

    foreach ($comentarios as $fila) {
        $item = array();
        $item["id_publicacion"] = $fila["id_publicacion"];
        $item["id_usuario"] = $fila["id_usuario"];
        $item["id_comentario"] = $fila["id_comentario"];
        $item["id_padre"] = $fila["id_padre"];
        $item["comentario"] = $fila["comentario"];
        $item["fecha_creacion"] = $fila["fecha_hora_creacion"];
        $item["alias"] = $fila["alias"];
        
        $item["avatar_usuario"] = "";
        if(!empty($fila["avatar"])) {
            $item["avatar_usuario"] = base64_encode($fila["avatar"]);
        }

        $item["likes"] = intval($fila["likes"]);
        $item["dislikes"] = intval($fila["dislikes"]);
        array_push($response["comentarios"], $item);
    }

    echo json_encode([
        "exito" => true,
        "mensaje" => "Comentarios obtenidos exitosamente",
        "datos" => $response["comentarios"]
    ]);

} else {
    echo json_encode([
        "exito" => false,
        "mensaje" => "Error al obtener comentarios: " . $conn->error
    ]);
}

$conn->close();
?>
