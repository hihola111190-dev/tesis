<?php
header('Content-Type: application/json');

// almacenamiento simple en archivo (solo para desarrollo)
$store = __DIR__ . '/mensajes_supervisor_store.json';
if (!file_exists($store)) file_put_contents($store, json_encode(['mensajes' => []], JSON_PRETTY_PRINT));

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    if (!$data) { echo json_encode(['success'=>false,'message'=>'JSON inválido']); exit; }
    $emisor = $data['emisor'] ?? 'anon';
    $destinatario = $data['destinatario'] ?? 'all';
    $texto = $data['mensaje'] ?? ($data['texto'] ?? '');
    $fecha = date('Y-m-d H:i:s');

    $storeData = json_decode(file_get_contents($store), true);
    $storeData['mensajes'][] = ['emisor'=>$emisor,'destinatario'=>$destinatario,'texto'=>$texto,'fecha'=>$fecha];
    file_put_contents($store, json_encode($storeData, JSON_PRETTY_PRINT));
    echo json_encode(['success'=>true,'message'=>'Mensaje enviado']);
    exit;
}

// GET: devolver mensajes (últimos 50)
$storeData = json_decode(file_get_contents($store), true);
$mensajes = array_slice(array_reverse($storeData['mensajes']), 0, 50);
echo json_encode(['success'=>true,'mensajes'=>$mensajes]);
exit;