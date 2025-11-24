<?php
header('Content-Type: application/json; charset=utf-8'); 

require 'database_conexion.php';

$json = file_get_contents('php://input');
$data = json_decode($json, true);

if(isset($data['id_usuario']) && isset($data['titulo'])) {

    $id_usuario = $data['id_usuario'];
    $titulo = $data['titulo'];

    $descripcion = isset($data['descripcion']) ? $data['descripcion'] : ""; 
    
    // 0 = ELIMINADO, 1 = PUBLICADO, 2 = BORRADOR
    $estado = isset($data['estado']) ? $data['estado'] : "PUBLICADO"; 

    $fecha = isset($data['fecha_creacion']) ? $data['fecha_creacion'] : date('Y-m-d H:i:s');

    $sql = "CALL sp_crear_publicacion(?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("issss", $id_usuario, $titulo, $descripcion, $estado, $fecha);

        if ($stmt->execute()) {
            $resultado = $stmt->get_result();
            $fila = $resultado->fetch_assoc();

            echo json_encode([ 
                "exito" => true,
                "mensaje" => "Publicación creada correctamente (SP)",
                "id_publicacion" => $fila['id_publicacion'] 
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