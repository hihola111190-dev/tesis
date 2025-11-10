<?php
header('Content-Type: application/json');
$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'] ?? '';
// Elimina en la base de datos
// Ejemplo: mysqli_query($conn, "DELETE FROM supervisores WHERE id='$id'");
echo json_encode(['success' => true, 'message' => 'Supervisor eliminado']);