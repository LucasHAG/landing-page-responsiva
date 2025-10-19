<?php
session_start();


if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin-login.html");
    exit();
}


$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "iclad";

$conn = new mysqli($host, $usuario, $senha, $banco);
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}


$admin_id = $_SESSION['admin_id'];
$novo_nome = $_POST['nome'];
$novo_login = $_POST['login'];
$nova_senha = $_POST['senha'];


$sql_verifica = "SELECT id FROM administrador WHERE login = ? AND id != ?";
$stmt_verifica = $conn->prepare($sql_verifica);
$stmt_verifica->bind_param("si", $novo_login, $admin_id);
$stmt_verifica->execute();
$stmt_verifica->store_result();

if ($stmt_verifica->num_rows > 0) {

    header("Location: ../admin-perfil.php?erro=login-existente");
    exit();
}

$stmt_verifica->close();


if (!empty($nova_senha)) {
    $senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
    $sql = "UPDATE administrador SET nome = ?, login = ?, senha = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $novo_nome, $novo_login, $senha_hash, $admin_id);
} else {
    $sql = "UPDATE administrador SET nome = ?, login = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $novo_nome, $novo_login, $admin_id);
}

if ($stmt->execute()) {

    $_SESSION['admin_nome'] = $novo_nome;
    $_SESSION['admin_login'] = $novo_login;

    header("Location: ../admin-perfil.php?sucesso=1");
    exit();
} else {
    echo "Erro ao atualizar perfil: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>