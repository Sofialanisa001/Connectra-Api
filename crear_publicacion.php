<?php
header('Content-Type: application/json; charset=utf-8'); // RESPUESTA EN JSON 

// añadir SIEMPRE la conexion
require 'database_conexion.php';

// json que envia el android
$json = file_get_contents('php://input');
$data = json_decode($json, true);

// validar que usuario y titulo existan
if(isset($data['id_usuario']) && isset($data['titulo'])) {

    $id_usuario = $data['id_usuario'];
    $titulo = $data['titulo'];

    // si no se manda la descripcion que se quede vacía
    $descripcion = isset($data['descripcion']) ? $data['descripcion'] : ""; 
    
    // 0 = ELIMINADO, 1 = PUBLICADO, 2 = BORRADOR
    $estado = isset($data['estado']) ? $data['estado'] : "PUBLICADO"; 

    // RECIBIR LA FECHA
    $fecha = isset($data['fecha_creacion']) ? $data['fecha_creacion'] : date('Y-m-d H:i:s');

    $sql = "CALL sp_crear_publicacion(?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        // hacemos los binding
        // "issss" = int, string, string, string, string
        $stmt->bind_param("issss", $id_usuario, $titulo, $descripcion, $estado, $fecha);

        // ejecutar
        if ($stmt->execute()) {
            $resultado = $stmt->get_result();
            $fila = $resultado->fetch_assoc();

            echo json_encode([ // exito
                "exito" => true,
                "mensaje" => "Publicación creada correctamente (SP)",
                "id_publicacion" => $fila['id_publicacion'] // ID devuelto por el SP
            ]);
        } else {
            echo json_encode([ // error sql
                "exito" => false,
                "mensaje" => "Error al ejecutar SP: " . $stmt->error
            ]);
        }
        $stmt->close();
    } else {
        echo json_encode([ // error al preparar
            "exito" => false,
            "mensaje" => "Error al preparar la consulta: " . $conn->error
        ]);
    }

} else {
    echo json_encode([ // Faltan datos
        "exito" => false,
        "mensaje" => "Faltan datos obligatorios (id_usuario o titulo)"
    ]);
}

// CERRAR LA CONEXION
$conn->close();
?>