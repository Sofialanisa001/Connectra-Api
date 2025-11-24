<?php

error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json; charset=utf-8');
require 'database_conexion.php';

$json = file_get_contents('php://input');
$data = json_decode($json, true);

if(isset($data['correo']) && isset($data['contrasena'])) {

    $correo = $data['correo'];
    $contrasena = $data['contrasena'];

    $sql = "CALL sp_login_usuario(?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("ss", $correo, $contrasena);
        
        if ($stmt->execute()) {
            $resultado = $stmt->get_result();
            
            if ($fila = $resultado->fetch_assoc()) {
                $avatarBase64 = "";
                if (!empty($fila['avatar'])) {
                    $avatarBase64 = base64_encode($fila['avatar']);
                }

                echo json_encode([
                    "exito" => true,
                    "mensaje" => "Login correcto",
                    "usuario" => [
                        "id_usuario" => $fila['id_usuario'],
                        "nombre" => $fila['nombre'],
                        "apellido_paterno" => $fila['apellido_paterno'],
                        "apellido_materno" => $fila['apellido_materno'],
                        "alias" => $fila['alias'],
                        "telefono" => $fila['telefono'],
                        "direccion" => $fila['direccion'],
                        "avatar_base64" => $avatarBase64 
                    ]
                ]);
            } else {
                echo json_encode(["exito" => false, "mensaje" => "Correo o contraseña incorrectos"]);
            }
        } else {
            echo json_encode(["exito" => false, "mensaje" => "Error SP: " . $stmt->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(["exito" => false, "mensaje" => "Error prepare: " . $conn->error]);
    }

} else {
    echo json_encode(["exito" => false, "mensaje" => "Faltan datos"]);
}
$conn->close();
?>