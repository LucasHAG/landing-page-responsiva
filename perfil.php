<?php
session_start();


if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.html");
    exit();
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Meu Perfil - ICLAD Magazine</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="login-page">

    <header>
        <nav>
            <a href="index.php" class="logo">
                <img src="imagens/logo.png" alt="Logo da ICLAD Magazine">
            </a>
        </nav>
    </header>


    <main class="perfil-page">
        <div class="form-container">
            <div class="form-box">
                <h2>Meu Perfil</h2>

                <form action="php/atualizar-perfil.php" method="POST">

                    <div class="form-group">
                        <label for="nome">Nome</label>
                        <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($_SESSION['usuario_nome']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="email">E-mail</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_SESSION['usuario_email']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="senha">Nova Senha</label>
                        <div class="password-container">
                            <input type="password" id="senha" name="senha" placeholder="Digite nova senha">
                            <img src="imagens/eye-close.svg" alt="Mostrar senha" class="toggle-password" onclick="togglePassword('senha', this)">
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">
                        <span>Salvar Alterações</span>
                    </button>
                </form>
            </div>
        </div>

        <div style="text-align: center; margin: 5px 0 40px 0;">
            <a href="php/logout.php" style="
                background-color: #f44336;
                color: white;
                padding: 15px 50px;
                border: 1px solid #f44336;
                font-size: 18px;
                border-radius: 5px;
                cursor: pointer;
                text-align: center;
                font-weight: bold;
                text-decoration: none;
                display: inline-block;
                transition: background-color 0.3s ease, transform 0.3s ease;
            "
            onmouseover="this.style.backgroundColor='#d32f2f'; this.style.transform='scale(1.05)'"
            onmouseout="this.style.backgroundColor='#f44336'; this.style.transform='scale(1)'">
                Sair da Conta
            </a>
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

<script src="js/script.js"></script>

</body>
</html>