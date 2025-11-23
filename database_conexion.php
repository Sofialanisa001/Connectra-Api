<?php
$server = "localhost";
$usuario = "root";
$contrasena = "";
$db_nombre = "connectra";
$puerto = 3310; 

$conn = new mysqli($server, $usuario, $contrasena, $db_nombre, $puerto);

// Verificar conexión
if ($conn->connect_error) {
    die(json_encode([ // RESPONDER CON JSON
        "exito" => false, 
        "mensaje" => "Error de conexión: " . $conn->connect_error
    ]));
}

$conn->set_charset("utf8");
?>