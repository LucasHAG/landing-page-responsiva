<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin-login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Gerar Cupons - ICLAD Magazine</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .cupom-form {
            max-width: 600px;
            margin: 10px auto;
            background: #f9f9f9;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .cupom-form h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #4161d3;
        }

        .form-group-cupom {
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 6px;
        }

        select, input[type="number"], input[type="text"] {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        .submit-btn-cupom {
            display: block;
            width: 100%;
            padding: 14px;
            background-color: #4161d3;
            color: white;
            border: none;
            font-size: 18px;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .submit-btn-cupom:hover {
            background-color: #2c46a0;
        }

        .form-note {
            font-size: 14px;
            color: #555;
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

    <main>
        <form class="cupom-form" action="php/processar-cupom.php" method="POST">
            <h2>Gerar Cupons</h2>

            <div class="form-group-cupom">
                <label for="tipo">Tipo de Cupom</label>
                <select id="tipo" name="tipo" required onchange="toggleTipoCupom(this.value)">
                    <option value="">Selecione</option>
                    <option value="desconto">Desconto (%)</option>
                    <option value="frete">Frete Grátis</option>
                </select>
            </div>

            <div class="form-group-cupom" id="porcentagem-group" style="display: none;">
                <label for="porcentagem">Porcentagem de Desconto</label>
                <select id="porcentagem" name="porcentagem">
                    <option value="">Selecione</option>
                    <option value="5">5%</option>
                    <option value="10">10%</option>
                    <option value="12">12%</option>
                    <option value="15">15%</option>
                    <option value="20">20%</option>
                    <option value="25">25%</option>
                    <option value="30">30%</option>
                </select>
            </div>

            <div class="form-group-cupom" id="valor-minimo-group" style="display: none;">
                <label for="valor_minimo">Valor mínimo para frete grátis (R$)</label>
                <input type="number" name="valor_minimo" id="valor_minimo" min="0" step="0.01">
            </div>

            <div class="form-group-cupom">
                <label for="quantidade">Quantidade de Usuários que vão receber</label>
                <input type="number" name="quantidade" id="quantidade" min="1" required>
                <div class="form-note">Será sorteado aleatoriamente entre os usuários cadastrados.</div>
            </div>

            <button type="submit" class="submit-btn-cupom">Gerar Cupom</button>

            <?php if (isset($_GET['sucesso']) && $_GET['sucesso'] == 1): ?>
                <div style="margin-top: 15px; color: green; font-weight: bold; text-align: center;">
                    Cupons gerados com sucesso!
                </div>
            <?php elseif (isset($_GET['erro'])): ?>
                <div style="margin-top: 15px; color: red; font-weight: bold; text-align: center;">
                    Ocorreu um erro ao gerar os cupons. Tente novamente.
                </div>
            <?php endif; ?>
        </form>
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
        function toggleTipoCupom(tipo) {
            document.getElementById('porcentagem-group').style.display = tipo === 'desconto' ? 'block' : 'none';
            document.getElementById('valor-minimo-group').style.display = tipo === 'frete' ? 'block' : 'none';
        }
    </script>
</body>
</html>
