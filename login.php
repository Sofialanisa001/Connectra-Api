<?php
// Desactivamos el "ruido" visual, pero atraparemos los errores manualmente
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json; charset=utf-8');

try {
    require 'database_conexion.php';

    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    if(isset($data['correo']) && isset($data['contrasena'])) {

        $correo = $data['correo'];
        $contrasena = $data['contrasena'];

        $sql = "CALL sp_login_usuario(?, ?)";
        
        // Usamos try-catch específico para la base de datos
        try {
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
                        echo json_encode(["exito" => false, "mensaje" => "Credenciales incorrectas"]);
                    }
                } else {
                    throw new Exception("Error execute: " . $stmt->error);
                }
                $stmt->close();
            } else {
                throw new Exception("Error prepare: " . $conn->error);
            }
        } catch (Exception $e) {
            // Aquí atrapamos si el SP no existe o la BD falla
            echo json_encode(["exito" => false, "mensaje" => "Error BD: " . $e->getMessage()]);
        }

    } else {
        echo json_encode(["exito" => false, "mensaje" => "Faltan datos"]);
    }
    
    $conn->close();

} catch (Exception $e) {
    // Error general (ej. archivo de conexión no encontrado)
    echo json_encode(["exito" => false, "mensaje" => "Error PHP: " . $e->getMessage()]);
}
?>