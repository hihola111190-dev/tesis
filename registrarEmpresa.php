<?php
header('Content-Type: application/json');
$store = __DIR__ . '/empresas_store.json';
if (!file_exists($store)) file_put_contents($store, json_encode(['empresas' => []], JSON_PRETTY_PRINT));

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    echo json_encode(['success'=>false,'message'=>'JSON inválido']);
    exit;
}
$nombre = trim($input['nombre'] ?? '');
$importancia = trim($input['importancia'] ?? '');
$ubicacion = trim($input['ubicacion'] ?? '');

if ($nombre === '') {
    echo json_encode(['success'=>false,'message'=>'Nombre requerido']);
    exit;
}

$data = json_decode(file_get_contents($store), true);
$id = time() . rand(100,999);
$data['empresas'][] = ['id'=>$id,'nombre'=>$nombre,'importancia'=>$importancia,'ubicacion'=>$ubicacion];
file_put_contents($store, json_encode($data, JSON_PRETTY_PRINT));
echo json_encode(['success'=>true,'message'=>'Empresa creada','empresa'=>['id'=>$id,'nombre'=>$nombre,'importancia'=>$importancia,'ubicacion'=>$ubicacion]]);