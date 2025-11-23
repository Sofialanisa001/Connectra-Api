<?php
error_reporting(0);
header('Content-Type: application/json; charset=utf-8');
require 'database_conexion.php';

$json = file_get_contents('php://input');
$data = json_decode($json, true);

// checar campos obligatorios
if(isset($data['id_publicacion']) && isset($data['imagen_base64'])) {

    // sacar los datos
    $id_publicacion = $data['id_publicacion'];
    $imagen_base64 = $data['imagen_base64'];
    $descripcion = isset($data['descripcion']) ? $data['descripcion'] : "";
    $estado = isset($data['estado']) ? $data['estado'] : 1; 
    $fecha = isset($data['fecha_creacion']) ? $data['fecha_creacion'] : date('Y-m-d H:i:s');
    
    // texto a binario
    $imagenBinaria = base64_decode($imagen_base64);

    $sql = "CALL sp_crear_imagen(?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $null = null; 
        $stmt->bind_param("ibsis", $id_publicacion, $null, $descripcion, $estado, $fecha);

        // se manda lo binario separado
        $stmt->send_long_data(1, $imagenBinaria);

        if ($stmt->execute()) {
            $resultado = $stmt->get_result();
            $fila = $resultado->fetch_assoc();

            // se retorna el resultado
            echo json_encode([
                "exito" => true,
                "mensaje" => "Imagen subida correctamente",
                "id_imagen" => $fila['id_imagen']
            ]);
        } else {
            echo json_encode(["exito" => false, "mensaje" => "Error SP: " . $stmt->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(["exito" => false, "mensaje" => "Error prepare: " . $conn->error]);
    }

} else {
    echo json_encode(["exito" => false, "mensaje" => "Faltan datos (id_publicacion o imagen)"]);
}
$conn->close();
?>