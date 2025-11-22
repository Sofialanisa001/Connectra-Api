<?php
ini_set('memory_limit', '512M'); // Subir a 512MB
ini_set('max_execution_time', 300); // Darle 5 minutos
error_reporting(0);
header('Content-Type: application/json; charset=utf-8');
require 'database_conexion.php';

$response = array();
$response["publicaciones"] = array();

$sql = "CALL sp_obtener_publicaciones()";
$result = $conn->query($sql);

if ($result) {
    // tenemos que liberar el SP para poder hacer otras consultas dentro del while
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
        
        // Avatar del usuario (Base64)
        $item["avatar_usuario"] = "";
        if(!empty($fila["avatar"])) {
            $item["avatar_usuario"] = base64_encode($fila["avatar"]);
        }

        // Obtener las imágenes de la publicación
        $id_pub = $fila["id_publicacion"];
        $sqlFotos = "SELECT imagen, descripcion FROM imagenes WHERE id_publicacion = $id_pub AND estado = 1";
        $resFotos = $conn->query($sqlFotos);
        
        $listaFotos = array();
        if ($resFotos) {
            while($foto = $resFotos->fetch_assoc()) {
                $imgItem = array();
                $imgItem["descripcion"] = $foto["descripcion"];
                // Convertir BLOB imagen a Base64
                $imgItem["imagen_base64"] = base64_encode($foto["imagen"]);
                array_push($listaFotos, $imgItem);
            }
        }
        
        // Metemos la lista de fotos dentro de la publicación
        $item["imagenes"] = $listaFotos;

        // Agregamos al array final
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