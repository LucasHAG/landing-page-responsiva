<?php
session_start();


if (!isset($_SESSION['admin_id'])) {
    header("Location: admin-login.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "iclad");

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}


if (isset($_POST['pedido_id']) && isset($_POST['status'])) {
    $pedido_id = $_POST['pedido_id'];
    $status = $_POST['status'];


    $sql = "UPDATE pedidos SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("si", $status, $pedido_id);
        if ($stmt->execute()) {

            header("Location: ../admin-pedidos.php?status_atualizado=true");
            exit();
        } else {

            echo "Erro ao atualizar o status: " . $stmt->error;
        }
    } else {

        echo "Erro na preparação da consulta: " . $conn->error;
    }
} else {
    echo "Dados inválidos.";
}

$conn->close();
?>
