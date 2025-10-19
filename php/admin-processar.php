<?php
session_start();

$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "iclad";

$conn = new mysqli($host, $usuario, $senha, $banco);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

$login = $_POST['login'];
$senha_input = $_POST['senha'];


$sql = "SELECT * FROM administrador WHERE login = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $login);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    header("Location: ../admin-login.html?erro=admin-nao-encontrado");
    exit();
}

$admin = $resultado->fetch_assoc();

if (!password_verify($senha_input, $admin['senha'])) {
    header("Location: ../admin-login.html?erro=senha-incorreta");
    exit();
}


$_SESSION['admin_id'] = $admin['id'];
$_SESSION['admin_login'] = $admin['login'];
$_SESSION['admin_nome'] = $admin['nome'];
header("Location: ../index.php");
exit();
?>