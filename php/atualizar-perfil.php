<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.html");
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

$usuario_id = $_SESSION['usuario_id'];
$novo_nome = $_POST['nome'];
$novo_email = $_POST['email'];
$nova_senha = $_POST['senha'];


$sql_verifica = "SELECT id FROM usuario WHERE email = ? AND id != ?";
$stmt_verifica = $conn->prepare($sql_verifica);
$stmt_verifica->bind_param("si", $novo_email, $usuario_id);
$stmt_verifica->execute();
$stmt_verifica->store_result();

if ($stmt_verifica->num_rows > 0) {
    header("Location: ../perfil.php?erro=email-existente");
    exit();
}

$stmt_verifica->close();


if (!empty($nova_senha)) {
    $senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
    $sql = "UPDATE usuario SET nome = ?, email = ?, senha = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $novo_nome, $novo_email, $senha_hash, $usuario_id);
} else {
    $sql = "UPDATE usuario SET nome = ?, email = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $novo_nome, $novo_email, $usuario_id);
}

if ($stmt->execute()) {
    $_SESSION['usuario_nome'] = $novo_nome;
    $_SESSION['usuario_email'] = $novo_email;
    header("Location: ../perfil.php?sucesso=1");
    exit();
} else {
    echo "Erro ao atualizar perfil: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>