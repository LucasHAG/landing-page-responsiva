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


$email = $_POST['email'];
$senha = $_POST['senha'];


$sql = "SELECT * FROM usuario WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 1) {
    $usuario = $resultado->fetch_assoc();


    if (password_verify($senha, $usuario['senha'])) {

        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['usuario_email'] = $usuario['email'];

        header("Location: ../index.php");
        exit();
    } else {
        header("Location: ../login.html?erro=login");
        exit();
    }
} else {
    header("Location: ../login.html?erro=email");
    exit();
}

$stmt->close();
$conn->close();
?>