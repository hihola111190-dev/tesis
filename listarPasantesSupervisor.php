<?php
header('Content-Type: application/json');
$email_sup = $_GET['email'] ?? '';
$pasantes = [
    ["nombre" => "Esteban Pasante", "email" => "esteban@demo.com", "horas_totales" => 360, "horas_cumplidas" => 160],
    ["nombre" => "Lucía Aprendiz", "email" => "lucia@demo.com", "horas_totales" => 320, "horas_cumplidas" => 220]
];
echo json_encode(["success" => true, "pasantes" => $pasantes]);