<?php
header('Content-Type: application/json');
$supervisores = [
    ["nombre" => "Juan Supervisor", "email" => "juan@demo.com"],
    ["nombre" => "María López", "email" => "maria@demo.com"]
];
echo json_encode(["success" => true, "supervisores" => $supervisores]);