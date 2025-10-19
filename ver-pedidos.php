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
$sql = "SELECT * FROM pedidos WHERE usuario_id = ? ORDER BY data_pedido DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$pedidos = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Meus Pedidos - ICLAD Magazine</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .pedidos-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 30px;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .pedidos-container h2 {
            text-align: center;
            color: #4161d3;
            margin-bottom: 30px;
            font-size: 28px;
        }

        .pedido {
            border-bottom: 1px solid #ccc;
            padding: 20px 0;
        }

        .pedido:last-child {
            border-bottom: none;
        }

        .pedido strong {
            color: #333;
        }

        .pedido ul {
            padding-left: 20px;
            margin: 10px 0;
        }

        .pedido-status {
            margin-top: 10px;
            font-weight: bold;
            color: green;
        }

        .nenhum-pedido {
            text-align: center;
            font-size: 20px;
            margin-top: 60px;
        }

        .btn-ir-comprar {
            display: block;
            margin: 40px auto 0;
            padding: 12px 30px;
            background-color: #4161d3;
            color: white;
            font-size: 18px;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            text-decoration: none;
            transition: background-color 0.3s ease, transform 0.2s ease;
            width: fit-content;
        }

        .btn-ir-comprar:hover {
            background-color: #2f47b8;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<?php include "php/header-user.php"; ?>

<main>
    <div class="pedidos-container">
        <h2>Meus Pedidos</h2>

        <?php if (empty($pedidos)): ?>
            <p class="nenhum-pedido">Você ainda não fez nenhum pedido.</p>
            <a href="index.php" class="btn-ir-comprar">Ir Comprar</a>
        <?php else: ?>
            <?php foreach ($pedidos as $pedido): ?>
                <div class="pedido">
                    <strong>Data:</strong> <?= date('d/m/Y H:i', strtotime($pedido['data_pedido'])) ?><br>
                    <strong>Total:</strong> R$ <?= number_format($pedido['total'], 2, ',', '.') ?><br>
                    <strong>Pagamento:</strong> <?= ucfirst($pedido['pagamento']) ?><br>
                    <strong>Entrega:</strong> <?= $pedido['entrega_tipo'] === 'entrega' ? 'Entrega em casa' : 'Buscar na loja' ?><br>
                    <strong>Produtos:</strong>
                    <ul>
                        <?php foreach (json_decode($pedido['produtos'], true) as $produto): ?>
                            <li><?= $produto['nome'] ?> x <?= $produto['quantidade'] ?> - R$ <?= number_format($produto['subtotal'], 2, ',', '.') ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="pedido-status">
                        <?php

                            if (isset($pedido['status']) && $pedido['status'] === 'pronto') {
                                echo $pedido['entrega_tipo'] === 'entrega'
                                    ? "Seu pedido já saiu para entrega."
                                    : "Seu pedido está pronto para retirada.";
                            } elseif (isset($pedido['status']) && $pedido['status'] === 'entregue') {
                                echo "Pedido entregue com sucesso.";
                            } else {
                                echo "Seu pedido está sendo preparado.";
                            }
                        ?>
                    </div>
                </div>
            <?php endforeach; ?>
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
