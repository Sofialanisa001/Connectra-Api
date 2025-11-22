<?php
header('Content-Type: application/json; charset=utf-8');
require 'database_conexion.php';

$json = file_get_contents('php://input');
$data = json_decode($json, true);

if(isset($data['correo']) && isset($data['contrasena']) && isset($data['alias'])) {

    $correo = $data['correo'];
    $contrasena = $data['contrasena']; 
    $nombre = isset($data['nombre']) ? $data['nombre'] : "";
    $apellidoP = isset($data['apellido_paterno']) ? $data['apellido_paterno'] : "";
    $apellidoM = isset($data['apellido_materno']) ? $data['apellido_materno'] : "";
    $alias = $data['alias'];
    $telefono = isset($data['telefono']) ? $data['telefono'] : "";
    $direccion = isset($data['direccion']) ? $data['direccion'] : "";
    
    $avatarBinario = "";
    
    $avatarBinario = $data['avatar_base64'] ? base64_decode($data['avatar_base64']) : null;

    $sql = "CALL sp_registrar_usuario(?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        // s = string, b = blob. 
        // correo, contrasena, nombre, apellido paterno, apellido materno, alias, telefono, direccion, avatar
        
        $null = null; // placeholder para el BLOB
        
        $stmt->bind_param("ssssssssb", 
            $correo, $contrasena, $nombre, $apellidoP, $apellidoM, 
            $alias, $telefono, $direccion, $null
        );

        // enviar el blob, el 8 es el parametro, empiezan con 0 
        $stmt->send_long_data(8, $avatarBinario);

        try {
            if ($stmt->execute()) {
                // Obtener el SELECT LAST_INSERT_ID()
                $resultado = $stmt->get_result();
                $fila = $resultado->fetch_assoc();
                
                echo json_encode([
                    "exito" => true,
                    "mensaje" => "Usuario registrado con SP (blob <tmb></tmb>)",
                    "id_usuario" => $fila['id_usuario'],
                    "alias" => $alias
                ]);
            } else {
                echo json_encode(["exito" => false, "mensaje" => "Error al ejecutar SP: " . $stmt->error]);
            }
        } catch (Exception $e) {
            echo json_encode(["exito" => false, "mensaje" => "Error (posible correo duplicado): " . $e->getMessage()]);
        }
        $stmt->close();
    } else {
        echo json_encode(["exito" => false, "mensaje" => "Error en prepare: " . $conn->error]);
    }

} else {
    echo json_encode(["exito" => false, "mensaje" => "Faltan datos obligatorios"]);
}
$conn->close();
?>