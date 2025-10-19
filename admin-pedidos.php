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

$pedidos = [];


$sql = "SELECT p.id, p.produtos, p.total, p.data_pedido, p.usuario_id, u.nome AS usuario_nome FROM pedidos p 
        JOIN usuario u ON p.usuario_id = u.id
        ORDER BY p.data_pedido DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $produtos = json_decode($row['produtos'], true);
        $pedidos[] = [
            'id' => $row['id'],
            'produtos' => $produtos,
            'total' => $row['total'],
            'data_pedido' => $row['data_pedido'],
            'usuario_nome' => $row['usuario_nome'],
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Pedidos - ICLAD Magazine</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background-color: #f2f2f2;
            font-family: Arial, sans-serif;
            margin: 0;
            padding-bottom: 50px;
        }

        .pedido-container {
            background-color: #fff;
            padding: 40px;
            border-radius: 12px;
            max-width: 1200px;
            margin: 50px auto;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 40px;
            color: #4161d3;
        }

        h2 {
            margin-top: 40px;
            color: #4161d3;
            border-bottom: 2px solid #4161d3;
            padding-bottom: 5px;
            font-size: 20px;
        }

        .produto-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
        }

        .produto-info {
            flex-grow: 1;
            text-overflow: ellipsis;
            overflow: hidden;
            white-space: nowrap;
        }

        .acao {
            text-align: center;
            margin-top: 10px;
        }

        .acoes a {
            padding: 8px;
            background-color: #4161d3;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
        }

        .acoes a:hover {
            background-color: #2c51a0;
        }

        .mensagem {
            text-align: center;
            font-weight: bold;
            margin-top: 58px;
            margin-bottom:28px;
            color: #333;
        }

        .total {
            font-weight: bold;
            font-size: 18px;
            margin-top: 15px;
        }

    </style>
</head>
<body>

<?php
include "php/header-admin.php";
?>

<div class="pedido-container">
    <h1>Pedidos Realizados</h1>

    <?php if (!empty($pedidos)): ?>
        <?php foreach ($pedidos as $pedido): ?>
            <h2>Pedido #<?= htmlspecialchars($pedido['id']) ?> - <?= htmlspecialchars($pedido['usuario_nome']) ?> (<?= date('d/m/Y H:i', strtotime($pedido['data_pedido'])) ?>)</h2>
            <div class="produtos">
                <?php foreach ($pedido['produtos'] as $produto): ?>
                    <div class="produto-item">
                        <div class="produto-info">
                            <p><strong>Nome:</strong> <?= htmlspecialchars($produto['nome']) ?></p>
                            <p><strong>Quantidade:</strong> <?= htmlspecialchars($produto['quantidade']) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <p class="total">Total do Pedido: R$ <?= number_format($pedido['total'], 2, ',', '.') ?></p>
            <div class="acao">
                <form method="post" action="php/atualizar-status.php">
                    <input type="hidden" name="pedido_id" value="<?= $pedido['id'] ?>">
                    <select name="status" onchange="this.form.submit()" style="padding: 8px; border-radius: 5px; background-color: #4161d3; color: #fff; border: none; cursor: pointer;">
                        <option value="Em preparo">Em Preparo</option>
                        <option value="pronto">Pedido Pronto</option>
                        <option value="entregue">Pedido Entregue</option>
                    </select>
                </form>
            </div>
            
        <?php endforeach; ?>
    <?php else: ?>
        <p class="mensagem">Nenhum pedido registrado<br>no sistema até o momento.</p>
    <?php endif; ?>
</div>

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
