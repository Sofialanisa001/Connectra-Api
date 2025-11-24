<?php
header('Content-Type: application/json');

require 'database_conexion.php';

if ($conn) {
    echo json_encode([
        "status" => "exito", 
        "mensaje" => "¡El servidor responde y la base de datos está conectada!",
        "version_php" => phpversion()
    ]);
} else {
    echo json_encode([
        "status" => "error", 
        "mensaje" => "No se pudo conectar"
    ]);
}

$conn->close();
?>