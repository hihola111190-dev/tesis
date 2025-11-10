<?php
header('Content-Type: application/json');
$store = __DIR__ . '/empresas_store.json';
if (!file_exists($store)) {
    echo json_encode(['success'=>true,'empresas'=>[]]);
    exit;
}
$data = json_decode(file_get_contents($store), true);
$empresas = $data['empresas'] ?? [];
echo json_encode(['success'=>true,'empresas'=>$empresas]);