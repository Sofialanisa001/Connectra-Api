<?php
header('Content-Type: application/json; charset=utf-8'); 

require 'database_conexion.php';

$json = file_get_contents('php://input');
$data = json_decode($json, true);

if(isset($data['id_usuario']) && isset($data['id_publicacion']) && isset($data['comentario'])) {

    $id_usuario = $data['id_usuario'];
    $id_publicacion = $data['id_publicacion'];
    $comentario = $data['comentario'];
    $id_padre = $data['id_padre'] ?? null;
    $fecha_creacion = $data['fecha_creacion'] ?? null;
    

    $sql = "CALL sp_crear_comentario(?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("iiiss", $id_usuario, $id_publicacion, $id_padre, $comentario, $fecha_creacion);

        if ($stmt->execute()) {
            $resultado = $stmt->get_result();
            $fila = $resultado->fetch_assoc();

            echo json_encode([ 
                "exito" => true,
                "mensaje" => "Comentario creado correctamente (SP)",
                "id_comentario" => $fila['id_comentario']
            ]);
        } else {
            echo json_encode([
                "exito" => false,
                "mensaje" => "Error al ejecutar SP: " . $stmt->error
            ]);
        }
        $stmt->close();
    } else {
        echo json_encode([ 
            "exito" => false,
            "mensaje" => "Error al preparar la consulta: " . $conn->error
        ]);
    }

} else {
    echo json_encode([ 
        "exito" => false,
        "mensaje" => "Faltan datos obligatorios (id_usuario o titulo)"
    ]);
}

$conn->close();
?>