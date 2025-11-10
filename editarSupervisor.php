<?php
header('Content-Type: application/json');
$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'] ?? '';
$nombre = $data['nombre'] ?? '';
$email = $data['email'] ?? '';
// Actualiza en la base de datos
// Ejemplo: mysqli_query($conn, "UPDATE supervisores SET nombre='$nombre', email='$email' WHERE id='$id'");
echo json_encode(['success' => true, 'message' => 'Supervisor editado']);