<?php
session_start();
$conn = new mysqli("localhost", "root", "", "iclad");
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

$carrinho = $_SESSION['carrinho'] ?? [];
$produtos = [];

if (!empty($carrinho)) {
    $ids = implode(",", array_keys($carrinho));
    $sql = "SELECT * FROM produtos WHERE id IN ($ids)";
    $resultado = $conn->query($sql);

    while ($row = $resultado->fetch_assoc()) {
        $produtos[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Carrinho - ICLAD Magazine</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .carrinho-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .carrinho-container h2 {
            text-align: center;
            color: #4161d3;
            margin-bottom: 30px;
        }

        .produto-carrinho {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #ddd;
            gap: 20px;
            transition: transform 0.3s ease;
        }

        .produto-carrinho:hover {
            transform: scale(1.3);
        }

        .produto-img img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }

        .produto-info {
            flex-grow: 1;
        }

        .produto-info h3 {
            font-size: 18px;
            margin-bottom: 5px;
            color: #333;
        }

        .produto-info p {
            font-size: 16px;
            color: #555;
        }

        .quantidade-remover {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quantidade-remover input[type="number"] {
            width: 60px;
            padding: 6px;
            font-size: 16px;
            text-align: center;
        }

        .btn-remover {
            background-color: #f44336;
            color: white;
            border: none;
            padding: 8px 14px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .btn-remover:hover {
            background-color: #d32f2f;
        }

        .carrinho-total {
            text-align: right;
            font-size: 18px;
            font-weight: bold;
            margin-top: 25px;
            color: #222;
        }

        .btn-finalizar {
            display: inline-block;
            padding: 10px 30px;
            background-color: #4161d3;
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-size: 16px;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .btn-finalizar:hover {
            background-color: #2f47b8;
            transform: scale(1.1);
        }

        .carrinho-container p {
            text-align: center;
            font-size: 18px;
        }

        .botoes-carrinho {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 30px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .btn-secundario {
            background-color: #555;
        }

        .btn-secundario:hover {
            background-color: #333;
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
<div class="carrinho-container">
    <h2>Meu Carrinho</h2>

    <?php if (empty($produtos)): ?>
        <div style="text-align: center; margin-top: 60px;">
            <p style="font-size: 20px; margin-bottom: 70px;">Seu carrinho está vazio no momento.</p>
            <div class="botoes-carrinho" style="justify-content: center; gap: 40px; display: flex; flex-wrap: wrap;">
                <a href="ver-pedidos.php" class="btn-finalizar btn-secundario">Acompanhar Pedidos</a>
                <a href="index.php" class="btn-finalizar">Ir Comprar</a>
            </div>
        </div>
    <?php else: ?>
        <?php
        $total = 0;
        foreach ($produtos as $p):
            $id = $p['id'];
            $qtd = $carrinho[$id];
            $subtotal = $p['preco'] * $qtd;
            $total += $subtotal;
        ?>
        <div class="produto-carrinho" data-id="<?= $id ?>">
            <div class="produto-img">
                <img src="<?= $p['imagem'] ?>" alt="<?= htmlspecialchars($p['nome']) ?>">
            </div>

            <div class="produto-info">
                <h3 style="margin-bottom: 5px;"><?= htmlspecialchars($p['nome']) ?></h3>
                <p style="margin-bottom: 10px; color: #4161d3; font-weight: bold;">R$ <?= number_format($p['preco'], 2, ',', '.') ?></p>
                <p style="text-align: center;">Subtotal: <strong class="subtotal">R$ <?= number_format($subtotal, 2, ',', '.') ?></strong></p>
            </div>

            <div class="quantidade-remover">
                <input type="number" class="quantidade-input" data-id="<?= $id ?>" value="<?= $qtd ?>" min="1">
                <form action="php/remover-carrinho.php" method="POST">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <button type="submit" class="btn-remover" title="Remover produto">✖</button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>

        <div class="carrinho-total">
            Total: <span id="total-formatado">R$ <?= number_format($total, 2, ',', '.') ?></span>
        </div>

        <div class="botoes-carrinho">
            <a href="ver-pedidos.php" class="btn-finalizar btn-secundario">Acompanhar Pedidos</a>
            <a href="finalizar.php" class="btn-finalizar">Finalizar Compra</a>
        </div>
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

<script>
document.querySelectorAll(".quantidade-input").forEach(input => {
    input.addEventListener("change", function () {
        const id = this.dataset.id;
        const novaQtd = parseInt(this.value);
        const container = document.querySelector(`.produto-carrinho[data-id='${id}']`);
        const precoTexto = container.querySelector(".produto-info p").innerText;
        const preco = parseFloat(precoTexto.replace("R$", "").replace(",", "."));
        const novoSubtotal = preco * novaQtd;

        container.querySelector(".subtotal").innerText = "R$ " + novoSubtotal.toFixed(2).replace(".", ",");


        let novoTotal = 0;
        document.querySelectorAll(".produto-carrinho").forEach(prod => {
            const qtd = parseInt(prod.querySelector(".quantidade-input").value);
            const precoText = prod.querySelector(".produto-info p").innerText;
            const precoItem = parseFloat(precoText.replace("R$", "").replace(",", "."));
            novoTotal += qtd * precoItem;
        });

        document.getElementById("total-formatado").innerText = "R$ " + novoTotal.toFixed(2).replace(".", ",");
    });
});
</script>

</body>
</html>
