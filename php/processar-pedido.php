<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "iclad");
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

$usuario_id = $_SESSION['usuario_id'];
$carrinho = $_SESSION['carrinho'] ?? [];

if (empty($carrinho)) {
    echo "<p style='text-align:center; margin-top:30px;'>Carrinho vazio.</p>";
    exit();
}


$ids = implode(",", array_keys($carrinho));
$sql = "SELECT * FROM produtos WHERE id IN ($ids)";
$result = $conn->query($sql);

$produtos = [];
$total = 0;

while ($row = $result->fetch_assoc()) {
    $id = $row['id'];
    $qtd = $carrinho[$id];
    $subtotal = $qtd * $row['preco'];
    $total += $subtotal;
    $produtos[] = [
        'nome' => $row['nome'],
        'quantidade' => $qtd,
        'subtotal' => $subtotal
    ];
}


$entrega = $_POST['entrega'];
$endereco = $entrega === 'entrega' ? ($_POST['endereco'] . ', ' . $_POST['bairro'] . ', ' . $_POST['cidade'] . ' - Tel: ' . $_POST['telefone']) : null;
$pagamento = $_POST['pagamento'];
$parcelas = ($pagamento === 'credito') ? (int)($_POST['parcelas'] ?? 1) : null;

$codigo_cupom = $_POST['codigo_cupom'] ?? null;
$desconto = 0;
$frete_gratis = false;

if ($codigo_cupom) {

    $sql_cupom = "SELECT * FROM cupons WHERE codigo = ? AND valido = 1 AND usado = 0";
    $stmt_cupom = $conn->prepare($sql_cupom);
    $stmt_cupom->bind_param("s", $codigo_cupom);
    $stmt_cupom->execute();
    $result_cupom = $stmt_cupom->get_result();

    if ($result_cupom->num_rows > 0) {
        $cupom = $result_cupom->fetch_assoc();


        if ($cupom['valor_minimo'] && $total < $cupom['valor_minimo']) {
            echo "<p style='text-align:center; margin-top:30px;'>Valor mínimo não atingido para o cupom.</p>";
            exit();
        }


        if ($cupom['tipo'] === 'desconto') {
            $desconto = ($cupom['porcentagem'] / 100) * $total;
            $total -= $desconto;
        } elseif ($cupom['tipo'] === 'frete') {
            $frete_gratis = true;
        }


        $stmt_update = $conn->prepare("UPDATE cupons SET usado = 1 WHERE id = ?");
        $stmt_update->bind_param("i", $cupom['id']);
        $stmt_update->execute();
    } else {
        echo "<p style='text-align:center; margin-top:30px;'>Cupom inválido ou já utilizado.</p>";
        exit();
    }
}


$produtos_json = json_encode($produtos, JSON_UNESCAPED_UNICODE);


$stmt = $conn->prepare("INSERT INTO pedidos (usuario_id, produtos, total, entrega_tipo, endereco, pagamento, parcelas, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'preparando')");
$stmt->bind_param("isdsssi", $usuario_id, $produtos_json, $total, $entrega, $endereco, $pagamento, $parcelas);
$stmt->execute();


unset($_SESSION['carrinho']);


header("Location: ../pedido-confirmado.php");
exit();
?>


