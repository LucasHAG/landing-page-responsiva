<?php
session_start();

$response = [
    "tipo" => null
];

if (isset($_SESSION['admin_id'])) {
    $response['tipo'] = "admin";
} elseif (isset($_SESSION['usuario_id'])) {
    $response['tipo'] = "usuario";
}

header('Content-Type: application/json');
echo json_encode($response);