<?php

header('Content-Type: application/json; charset=utf-8');
require 'database_conexion.php';

$input  = file_get_contents('php://input');
$data = json_decode($input , true);

if (!$data) {
    echo json_encode(["exito" => false, "mensaje" => "JSON inválido o vacío"]);
    exit;
}

$id_usuario     = $data["id_usuario"];
$id_publicacion =
    isset($data["id_publicacion"]) && $data["id_publicacion"] !== "" && $data["id_publicacion"] !== null
        ? intval($data["id_publicacion"])
        : "NULL";

$id_comentario =
    isset($data["id_comentario"]) && $data["id_comentario"] !== "" && $data["id_comentario"] !== null
        ? intval($data["id_comentario"])
        : "NULL";

$tipo           = $data["tipo"];
$target         = $data["target"];
$estado         = $data["estado"]; 

$sql = "CALL sp_guardar_voto(
        $id_usuario,
        " . ($id_publicacion === "NULL" ? "NULL" : $id_publicacion) . ",
        " . ($id_comentario === "NULL" ? "NULL" : $id_comentario) . ",
        '$tipo',
        '$target',
        '$estado'  
    );";

$result = mysqli_query($conn, $sql);

if ($result) {
    echo json_encode(["exito" => true, "mensaje" => "Voto procesado"]);
} else {
    echo json_encode(["exito" => false, "mensaje" => mysqli_error($conn), "sql" => $sql]);
}

mysqli_close($conn);
?>
