<?php
ini_set('memory_limit', '512M');
ini_set('max_execution_time', 300);
error_reporting(0);
header('Content-Type: application/json; charset=utf-8');
require 'database_conexion.php';

$response = array();
$response["publicaciones"] = array();

// Obtener ID del usuario logeado
$loggedId = isset($_GET["loggedId"]) ? intval($_GET["loggedId"]) : 0;

// Llamar SP CON parámetro
$sql = "CALL sp_obtener_publicaciones($loggedId)";
$result = $conn->query($sql);

if ($result) {
    $publicaciones = $result->fetch_all(MYSQLI_ASSOC);
    $result->close();
    $conn->next_result(); 

    foreach ($publicaciones as $fila) {
        $item = array();
        $item["id_publicacion"] = $fila["id_publicacion"];
        $item["id_usuario"] = $fila["id_usuario"];
        $item["titulo"] = $fila["titulo"];
        $item["descripcion"] = $fila["descripcion"];
        $item["fecha"] = $fila["fecha_creacion"];
        $item["alias"] = $fila["alias"];
        
        $item["avatar_usuario"] = "";
        if(!empty($fila["avatar"])) {
            $item["avatar_usuario"] = base64_encode($fila["avatar"]);
        }

        $id_pub = $fila["id_publicacion"];


        $item["likes"] = intval($fila["likes"]);
        $item["dislikes"] = intval($fila["dislikes"]);
        $item["user_vote"] = $fila["user_vote"];

        // 📌 IMAGENES
        $sqlFotos = "SELECT imagen, descripcion FROM imagenes WHERE id_publicacion = $id_pub AND estado = 1";
        $resFotos = $conn->query($sqlFotos);
        
        $listaFotos = array();
        if ($resFotos) {
            while($foto = $resFotos->fetch_assoc()) {
                $imgItem = array();
                $imgItem["descripcion"] = $foto["descripcion"];
                $imgItem["imagen_base64"] = base64_encode($foto["imagen"]);
                array_push($listaFotos, $imgItem);
            }
        }
        $item["imagenes"] = $listaFotos;

        array_push($response["publicaciones"], $item);
    }

    echo json_encode([
        "exito" => true,
        "mensaje" => "Feed obtenido",
        "datos" => $response["publicaciones"]
    ]);

} else {
    echo json_encode([
        "exito" => false,
        "mensaje" => "Error al obtener publicaciones: " . $conn->error
    ]);
}

$conn->close();
?>
