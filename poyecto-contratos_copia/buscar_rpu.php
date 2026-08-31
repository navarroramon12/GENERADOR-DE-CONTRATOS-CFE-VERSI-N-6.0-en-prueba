<?php

require 'conexion.php';

header('Content-Type: application/json');

$rpu = $_GET['rpu'] ?? '';

$stmt = $conn->prepare(
    "SELECT * FROM clientes WHERE rpu = ?"
);

$stmt->bind_param("s", $rpu);

$stmt->execute();

$resultado = $stmt->get_result();

if($fila = $resultado->fetch_assoc()){
    echo json_encode($fila);
}else{
    echo json_encode([
        "error" => true,
        "mensaje" => "RPU no encontrado"
    ]);
}

$stmt->close();
$conn->close();