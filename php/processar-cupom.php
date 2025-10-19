<?php
session_start();
require_once 'conexao.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin-login.html");
    exit();
}

$tipo = $_POST['tipo'];
$porcentagem = isset($_POST['porcentagem']) ? intval($_POST['porcentagem']) : null;
$valor_minimo = isset($_POST['valor_minimo']) ? floatval($_POST['valor_minimo']) : null;
$quantidade = intval($_POST['quantidade']);


if (!$tipo || $quantidade <= 0) {
    header("Location: ../gerar-cupons.php?erro=Dados inválidos.");
    exit();
}

if ($tipo === 'desconto' && !$porcentagem) {
    header("Location: ../gerar-cupons.php?erro=Porcentagem de desconto é obrigatória.");
    exit();
}

if ($tipo === 'frete' && !$valor_minimo) {
    header("Location: ../gerar-cupons.php?erro=Valor mínimo para frete grátis é obrigatório.");
    exit();
}


$stmt = $conn->prepare("SELECT id FROM usuario ORDER BY RAND() LIMIT ?");
$stmt->bind_param("i", $quantidade);
$stmt->execute();
$result = $stmt->get_result();

$usuarios = [];
while ($row = $result->fetch_assoc()) {
    $usuarios[] = $row['id'];
}

$stmt->close();


function gerarCodigo($length = 8) {
    return strtoupper(substr(bin2hex(random_bytes($length)), 0, $length));
}


$stmt = $conn->prepare("INSERT INTO cupons (codigo, tipo, porcentagem, valor_minimo, usuario_id) VALUES (?, ?, ?, ?, ?)");

foreach ($usuarios as $usuario_id) {
    $codigo = gerarCodigo();
    $porc = $tipo === 'desconto' ? $porcentagem : null;
    $minimo = $tipo === 'frete' ? $valor_minimo : null;

    $stmt->bind_param("ssddi", $codigo, $tipo, $porc, $minimo, $usuario_id);

    if (!$stmt->execute()) {
        header("Location: ../gerar-cupons.php?erro=Erro ao gerar cupom.");
        exit();
    }
}

$stmt->close();
$conn->close();

header("Location: ../gerar-cupons.php?sucesso=1");
exit();
?>
