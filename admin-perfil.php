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
    <title>Perfil Administrativo - ICLAD Magazine</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .crud-buttons {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 18px;
            margin-top: 20px;
        }

        .crud-buttons a {
            background-color: white;
            color: #4161d3;
            border: 2px solid #4161d3;
            border-radius: 8px;
            text-decoration: none;
            font-size: 18px;
            font-weight: bold;
            transition: transform 0.3s ease, background-color 0.3s ease;
            text-align: center;
            width: 100%;
            max-width: 380px;
            padding: 12px 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .crud-buttons a:hover {
            transform: scale(1.05);
            background-color: #f0f4ff;
        }

        .crud-inner {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .crud-icon {
            width: 30px;
            height: 30px;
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

    <main class="perfil-page">
        <div class="form-container" style="display: flex; flex-wrap: wrap; gap: 40px; justify-content: center;">

            <div class="form-box">
                <h2>Perfil do Administrador</h2>

                <form action="php/atualizar-admin.php" method="POST">
                    <div class="form-group">
                        <label for="nome">Nome</label>
                        <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($_SESSION['admin_nome']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="login">E-mail</label>
                        <input type="email" id="login" name="login" value="<?php echo htmlspecialchars($_SESSION['admin_login']); ?>" required>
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
                    <div id="mensagem-admin" style="text-align: center; margin-bottom: 15px;"></div>
                </form>
            </div>

            <div class="form-box">
                <h2>Gerenciamento de Produtos</h2>

                <div class="crud-buttons">
                    <a href="adicionar-produto.php">
                        <span class="crud-inner">
                            <img src="imagens/create.svg" alt="Adicionar" class="crud-icon">
                            Adicionar Produtos
                        </span>
                    </a>
                    <a href="editar-produto.php">
                        <span class="crud-inner">
                            <img src="imagens/update.svg" alt="Editar" class="crud-icon">
                            Editar Produtos
                        </span>
                    </a>
                    <a href="deletar-produto.php">
                        <span class="crud-inner">
                            <img src="imagens/delete.svg" alt="Deletar" class="crud-icon">
                            Deletar Produtos
                        </span>
                    </a>
                    <a href="exibir-produtos.php">
                        <span class="crud-inner">
                            <img src="imagens/read.svg" alt="Exibir" class="crud-icon">
                            Lista de Produtos
                        </span>
                    </a>
                    <a href="gerar-cupons.php">
                        <span class="crud-inner">
                            <img src="imagens/cupons.svg" alt="Cupons" class="crud-icon">
                            Gerar Cupons
                        </span>
                    </a>
                </div>
            </div>
        </div>


        <div style="text-align: center; margin: 40px 0;">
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
    <script src="js/admin-perfil-mensagem.js"></script>
</body>
</html>
