<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "iclad");
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

$usuario_id = $_SESSION['usuario_id'];
$sql = "SELECT * FROM pedidos WHERE usuario_id = ? ORDER BY data_pedido DESC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();

$pedido = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Pedido Confirmado - ICLAD Magazine</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .pedido-confirmado {
            max-width: 800px;
            margin: 40px auto;
            padding: 30px;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            font-size: 18px;
            text-align: center;
        }

        .pedido-confirmado h2 {
            color: #4161d3;
            margin-bottom: 20px;
            font-size: 26px;
        }

        .pedido-confirmado p {
            margin: 10px 0;
        }

        .resumo-pedido {
            text-align: left;
            margin-top: 30px;
        }

        .resumo-pedido ul {
            list-style: none;
            padding: 0;
        }

        .resumo-pedido li {
            margin-bottom: 8px;
        }

        .mensagem-status {
            margin-top: 60px;
            font-weight: bold;
            color: green;
        }
    </style>
</head>
<body>

<?php include "php/header-user.php"; ?>

<main>
    <div class="pedido-confirmado">
        <h2>Pedido Confirmado!</h2>
        <p>Seu pedido foi registrado com sucesso.</p>

        <?php if ($pedido): ?>
            <div class="resumo-pedido">
                <h3>Resumo do Pedido:</h3>
                <ul>
                    <?php
                    $produtos = json_decode($pedido['produtos'], true);
                    foreach ($produtos as $p) {
                        echo "<li><strong>{$p['nome']}</strong> x {$p['quantidade']} - R$ " . number_format($p['subtotal'], 2, ',', '.') . "</li>";
                    }
                    ?>
                    <li><strong>Total:</strong> R$ <?= number_format($pedido['total'], 2, ',', '.') ?></li>
                    <li><strong>Pagamento:</strong> <?= ucfirst($pedido['pagamento']) ?></li>
                    <li><strong>Entrega:</strong> <?= $pedido['entrega_tipo'] === 'loja' ? 'Buscar na Loja' : 'Entrega em Casa' ?></li>
                </ul>
            </div><br>

            <p class="mensagem-status">
                <?php
                if ($pedido['status'] === 'pronto') {
                    echo "Seu pedido está pronto.";
                } elseif ($pedido['status'] === 'entregue') {
                    echo "Seu pedido já saiu para entrega.";
                } else {
                    echo "Seu pedido já está sendo preparado.";
                }
                ?>
            </p>
        <?php else: ?>
            <p>Nenhum pedido encontrado.</p>
        <?php endif; ?>
    </div>
</main>

<footer>
         <div class="footer-container">
            <div class="footer-section">
                <h3>Formas de Pagamento</h3>
                <div class="payment-methods">
                    <div class="payment-item">
                        <img src="imagens/cartao.svg" alt="Cartão de Crédito/Débito">
                        <span class="tooltip">Cartão de Crédito/Débito</span>
                    </div>
                    <div class="payment-item">
                        <img src="imagens/pix.svg" alt="Pagamento via Pix">
                        <span class="tooltip">Pagamento via Pix</span>
                    </div>
                    <div class="payment-item">
                        <img src="imagens/dinheiro.svg" alt="Pagamento em Dinheiro">
                        <span class="tooltip">Pagamento em Dinheiro</span>
                    </div>
                </div>
            </div>

            <div class="footer-section">
                <h3>Horário de Funcionamento</h3>
                <p>Segunda à Sexta: 08:00 - 19:30</p>
                <p>Sábado: 07:00 - 19:30</p>
                <p>Domingo: 07:00 - 12:00</p>
            </div>

            <div class="footer-section">
                <h3>Endereço da Loja</h3>
                <p>Estrada de Águas Compridas, 1363</p>
                <p>Águas Compridas, Olinda/PE</p>
                <a href="https://g.co/kgs/qSqPUjk" target="_blank" class="maps-link">
                    <img src="imagens/maps.png" alt="Maps" class="maps-icon">
                    <span class="maps-tooltip">Como chegar</span>
                </a>
            </div>

            <div class="footer-section">
                <h3>Contato & Redes Sociais</h3>
                <a href="https://wa.me/5581987892982" class="social-link">
                    <img src="imagens/whatsapp.png" alt="WhatsApp">(81) 98789-2982
                </a>
                <a href="https://instagram.com/iclad_magazine" target="_blank" class="social-link">
                    <img src="imagens/instagram.png" alt="Instagram">@iclad_magazine
                </a>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2025 ICLAD Magazine. Todos os direitos reservados.</p>
        </div>
    </footer>


</body>
</html>
