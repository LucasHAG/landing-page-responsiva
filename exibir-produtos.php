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

$produtosPorCategoria = [];

$sql = "SELECT * FROM produtos ORDER BY categoria, nome";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $cat = $row['categoria'];
        if (!isset($produtosPorCategoria[$cat])) {
            $produtosPorCategoria[$cat] = [];
        }
        $produtosPorCategoria[$cat][] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Produtos Cadastrados - ICLAD Magazine</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background-color: #f2f2f2;
            font-family: Arial, sans-serif;
            margin: 0;
            padding-bottom: 50px;
        }

        .produto-info {
    display: flex;
    align-items: center;
    gap: 12px;
    width: 500px;
    overflow: hidden;
    white-space: nowrap;
    text-overflow: ellipsis;
}

.produto-info span {
    flex-grow: 1;
    text-overflow: ellipsis;
    overflow: hidden;
    white-space: nowrap;
}

        .container {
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            vertical-align: middle;
            font-size: 16px;
        }

        th {
            background-color: #e0e0e0;
            color: #333;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:nth-child(odd) {
            background-color: #eeeeee;
        }

        .acoes {
            display: flex;
            gap: 10px;
        }

        .acoes a {
            position: relative;
        }

        .acoes img {
            width: 32px;
            height: 32px;
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        .acoes img:hover {
            transform: scale(1.2);
        }

        .acoes a::after {
            content: attr(data-tooltip);
            position: absolute;
            bottom: -28px;
            left: 50%;
            transform: translateX(-50%);
            background-color: #444;
            color: #fff;
            padding: 4px 8px;
            font-size: 12px;
            border-radius: 4px;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s;
        }

        .acoes a:hover::after {
            opacity: 1;
        }

        .mensagem {
            text-align: center;
            font-weight: bold;
            margin-top: 40px;
            color: #333;
        }

        .miniatura {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid #ccc;
        }

        .produto-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }
    </style>
</head>
<body class="login-page">

    <header>
        <nav>
            <a href="index.php" class="logo">
                <img src="imagens/logo.png" alt="Logo da ICLAD Magazine">
            </a>
        </nav>
    </header>

<div class="container">
    <h1>Produtos Cadastrados</h1>

    <?php if (!empty($produtosPorCategoria)): ?>
        <?php foreach ($produtosPorCategoria as $categoria => $produtos): ?>
            <h2><?= htmlspecialchars($categoria) ?></h2>
            <table>
                <thead>
                    <tr>
                        <th>Produto</th>
                        <th>Preço</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($produtos as $produto): ?>
                        <tr>
                            <td>
                                <div class="produto-info">
                                    <img src="<?= htmlspecialchars($produto['imagem']) ?>" alt="Imagem" class="miniatura">
                                    <span><?= htmlspecialchars($produto['nome']) ?></span>
                                </div>
                            </td>
                            <td>R$ <?= number_format($produto['preco'], 2, ',', '.') ?></td>
                            <td class="acoes">
                                <a href="editar-produto.php?nome=<?= urlencode($produto['nome']) ?>" data-tooltip="Editar Produto">
                                    <img src="imagens/update.svg" alt="Editar">
                                </a>
                                <a href="deletar-produto.php?nome=<?= urlencode($produto['nome']) ?>" data-tooltip="Excluir Produto">
                                    <img src="imagens/delete.svg" alt="Deletar">
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="mensagem">Nenhum produto cadastrado.</p>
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
