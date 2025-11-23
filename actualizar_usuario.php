<?php

error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json; charset=utf-8');
require 'database_conexion.php';

$json = file_get_contents('php://input');
$data = json_decode($json, true);

if(isset($data['id_usuario']) && isset($data['correo']) && isset($data['alias'])) {

    $id_usuario = $data['id_usuario'];
    $correo = $data['correo'];
    $contrasena = isset($data['contrasena']) ? $data['contrasena'] : "";
    $nombre = $data['nombre'];
    $apellidoP = $data['apellido_paterno'];
    $apellidoM = $data['apellido_materno'];
    $alias = $data['alias'];
    $telefono = $data['telefono'];
    $direccion = $data['direccion'];
    
    $avatarBinario = $data['avatar_base64'] ? base64_decode($data['avatar_base64']) : null;

    $sql = "CALL sp_actualizar_usuario(?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $null = null;
        $stmt->bind_param("issssssssb", 
            $id_usuario, $correo, $contrasena, $nombre, $apellidoP, $apellidoM, 
            $alias, $telefono, $direccion, $null
        );
        if ($avatarBinario !== null) {
            $stmt->send_long_data(9, $avatarBinario);
        }

        try {
            if ($stmt->execute()) {
                echo json_encode(["exito" => true, "mensaje" => "Perfil actualizado"]);
            } else {
                echo json_encode(["exito" => false, "mensaje" => "Error SP: " . $stmt->error]);
            }
        } catch (Exception $e) {
            echo json_encode(["exito" => false, "mensaje" => "Error SQL: " . $e->getMessage()]);
        }
        $stmt->close();
    } else {
        echo json_encode(["exito" => false, "mensaje" => "Error prepare: " . $conn->error]);
    }

} else {
    echo json_encode(["exito" => false, "mensaje" => "Faltan datos (ID, correo o alias)"]);
}
$conn->close();
?>