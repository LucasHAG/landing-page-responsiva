<?php
$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "iclad";

$conn = new mysqli($host, $usuario, $senha, $banco);
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}


$nome_admin = "Administrador Teste";
$login_admin = "adminteste@gmail.com";
$senha_admin = "senha123";


$senha_hash = password_hash($senha_admin, PASSWORD_DEFAULT);


$sql = "INSERT INTO administrador (nome, login, senha, tentativas_login, ultima_tentativa)
        VALUES (?, ?, ?, 0, NULL)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $nome_admin, $login_admin, $senha_hash);

if ($stmt->execute()) {
    echo "<h3>Administrador criado com sucesso!</h3>";
    echo "Login: <strong>$login_admin</strong><br>";
    echo "Senha: <strong>$senha_admin</strong>";
} else {
    if (str_contains($stmt->error, 'Duplicate')) {
        echo "<p style='color:red;'>Erro: Login já está cadastrado.</p>";
    } else {
        echo "Erro: " . $stmt->error;
    }
}

$stmt->close();
$conn->close();
?>