<?php
session_start();
$nomeProduto = isset($_GET['nome']) ? trim($_GET['nome']) : '';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Produto - ICLAD Magazine</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .produto-pagina-container {
            display: flex;
            gap: 30px;
            max-width: 800px;
            margin: 40px auto;
            justify-content: center;
            flex-wrap: wrap;
        }

        .produto-container-azul:first-child {
            background-color: #4161d3;
            border-radius: 12px;
            padding: 20px;
            flex: 1 1 250px;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 350px;
            transition: transform 0.3s ease;
        }

        .produto-container-azul:first-child:hover {
            transform: scale(1.05);
        }

        .produto-container-azul:first-child img {
            max-width: 250px;
            width: 100%;
            border-radius: 8px;
        }

        .produto-container-azul:last-child {
            background-color: #4161d3;
            border-radius: 12px;
            flex: 2 1 400px;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 350px;
        }

        .produto-info-box {
            background-color: white;
            border-radius: 10px;
            padding: 25px;
            width: 90%;
            height: 90%;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .produto-info-box h2 {
            font-size: 22px;
            color: #4161d3;
            margin-bottom: 5px;
            text-align: center;
        }

        .preco-produto {
            font-size: 20px;
            color: #222;
            font-weight: bold;
            margin-bottom: 15px;
            text-align: center;
        }

        .descricao-container {
            flex: 1;
            background-color: #f5f5f5;
            border-radius: 6px;
            padding: 10px 15px;
            overflow-y: auto;
            margin-bottom: 20px;
        }

        .descricao-container p {
            font-size: 15px;
            color: #444;
            line-height: 1.4;
            text-align: justify;
        }

        .produto-info-box form,
        .editar-icone {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .quantidade-container {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
            justify-content: flex-start;
            width: 100%;
        }

        .quantidade-container input {
            width: 60px;
            padding: 6px;
            font-size: 16px;
            text-align: center;
        }

        .btn-carrinho {
            background-color: #4161d3;
            color: white;
            padding: 10px 25px;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s;
        }

        .btn-carrinho:hover {
            background-color: #2f47b8;
            transform: scale(1.05);
        }

        .editar-icone img {
            width: 80px;
            height: 80px;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .editar-icone img:hover {
            transform: scale(1.2);
        }

        .tooltip-editar {
            position: relative;
            display: inline-block;
        }

        .tooltip-editar .tooltip-text {
            visibility: hidden;
            background-color: black;
            color: #fff;
            text-align: center;
            border-radius: 6px;
            padding: 5px 10px;
            position: absolute;
            bottom: -35px;
            left: 50%;
            transform: translateX(-50%);
            opacity: 0;
            transition: opacity 0.3s ease;
            font-size: 14px;
            white-space: nowrap;
            z-index: 1;
        }

        .tooltip-editar:hover .tooltip-text {
            visibility: visible;
            opacity: 1;
        }
    </style>
</head>

<body>

<?php

if (isset($_SESSION['admin_id'])) {
    include "php/header-admin.php";
} elseif (isset($_SESSION['usuario_id'])) {
    include "php/header-user.php";
} else {
    include "php/header.php";
}
?>

<main>
    <?php
    if ($nomeProduto === '') {
        echo "<p style='text-align:center; margin-top:30px;'>Produto não especificado.</p>";
    } else {
        $conn = new mysqli("localhost", "root", "", "iclad");
        if ($conn->connect_error) {
            die("Erro na conexão: " . $conn->connect_error);
        }

        $sql = "SELECT * FROM produtos WHERE nome = ? LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $nomeProduto);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {
            $produto = $resultado->fetch_assoc();
            ?>

            <div class="produto-pagina-container">
                <!-- Imagem -->
                <div class="produto-container-azul">
                    <img src="<?= $produto['imagem'] ?>" alt="<?= htmlspecialchars($produto['nome']) ?>">
                </div>

                <!-- Informações -->
                <div class="produto-container-azul">
                    <div class="produto-info-box">
                        <div>
                            <h2><?= htmlspecialchars($produto['nome']) ?></h2>
                            <p class="preco-produto">R$ <?= number_format($produto['preco'], 2, ',', '.') ?></p>
                        </div>

                        <div class="descricao-container">
                            <?php if (!empty($produto['descricao'])): ?>
                                <p><?= htmlspecialchars($produto['descricao']) ?></p>
                            <?php else: ?>
                                <p>Produto sem descrição.</p>
                            <?php endif; ?>
                        </div>

                        <?php if (isset($_SESSION['admin_id'])): ?>
                            <div class="editar-icone">
                                <a href="editar-produto.php?nome=<?= urlencode($produto['nome']) ?>" data-tooltip="Editar Produto">
                                    <img src="imagens/editar.svg" alt="Editar Produto">
                                    <span class="tooltip-text">Editar Produto</span>
                                </a>
                            </div>
                        <?php else: ?>
                            <form action="php/adicionar-carrinho.php" method="POST">
                                <input type="hidden" name="id" value="<?= $produto['id'] ?>">
                                <div class="quantidade-container">
                                    <label for="quantidade">Quantidade:</label>
                                    <input type="number" name="quantidade" id="quantidade" value="1" min="1">
                                </div>
                                <button type="submit" class="btn-carrinho">Adicionar ao Carrinho</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <?php
        } else {
            echo "<p style='text-align:center; margin-top:30px;'>Produto não encontrado.</p>";
        }

        $stmt->close();
        $conn->close();
    }
    ?>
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

<script src="js/script.js"></script>
</body>
</html>
