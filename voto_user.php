<?php
ini_set('memory_limit', '512M');
ini_set('max_execution_time', 300);
header('Content-Type: application/json; charset=utf-8');

require 'database_conexion.php';

$userId = isset($_GET["id_usuario"]) ? intval($_GET["id_usuario"]) : 0;

if ($userId <= 0) {
    echo json_encode([
        "exito" => false,
        "mensaje" => "userId inválido"
    ]);
    exit;
}

$sql = "CALL sp_obtener_votos_usuario($userId)";
$result = $conn->query($sql);

$response = [];
$response["votos"] = [];

if ($result) {
    while ($fila = $result->fetch_assoc()) {
        $item = array(
            "id_publicacion" => $fila["id_publicacion"] ? intval($fila["id_publicacion"]) : null,
            "id_comentario"  => $fila["id_comentario"] ? intval($fila["id_comentario"]) : null,
            "tipo"           => $fila["tipo"],
            "target"         => $fila["target"]
        );

        array_push($response["votos"], $item);
    }

    echo json_encode([
        "exito" => true,
        "mensaje" => "Votos obtenidos",
        "votos" => $response["votos"]
    ]);
} else {
    echo json_encode([
        "exito" => false,
        "mensaje" => "Error al obtener votos: " . $conn->error
    ]);
}

$conn->close();
?>
