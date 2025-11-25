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

    // Importante: obtener todos los datos ANTES de cerrar el SP
    $votos = $result->fetch_all(MYSQLI_ASSOC);

    // Cerrar result set del SP
    $result->close();
    $conn->next_result();

    foreach ($votos as $fila) {
        $item = [
            "id_publicacion" => $fila["id_publicacion"] !== null ? intval($fila["id_publicacion"]) : null,
            "id_usuario" => $fila["id_usuario"] !== null ? intval($fila["id_usuario"]) : null,
            "id_comentario"  => $fila["id_comentario"] !== null ? intval($fila["id_comentario"]) : null,
            "tipo"           => $fila["tipo"],
            "target"         => $fila["target"]
        ];

        $response["votos"][] = $item;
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
