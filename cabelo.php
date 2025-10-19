<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Produtos de Cabelo - ICLAD Magazine</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .produtos-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 30px;
        }
        .produto {
            width: 23%;
            min-width: 200px;
            max-width: 250px;
            box-sizing: border-box;
            text-decoration: none;
        }
        .produto h3 {
            text-decoration: none;
            color: #333;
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
        <section class="produto-section">
            <div class="produto-box">
                <h2>Categoria: Produtos de Cabelo</h2>
                <div class="produtos-container">
                    <?php
                    $conn = new mysqli("localhost", "root", "", "iclad");
                    if ($conn->connect_error) {
                        die("Erro na conexão: " . $conn->connect_error);
                    }

                    $sql = "SELECT * FROM produtos WHERE categoria = 'cabelo' ORDER BY RAND()";
                    $resultado = $conn->query($sql);

                    if ($resultado->num_rows > 0) {
                        while ($produto = $resultado->fetch_assoc()) {
                            echo '<a class="produto" href="produto.php?nome=' . urlencode($produto['nome']) . '">';
                            echo '  <img src="' . $produto['imagem'] . '" alt="' . htmlspecialchars($produto['nome']) . '">';
                            echo '  <h3>' . htmlspecialchars($produto['nome']) . '</h3>';
                            echo '  <p>R$ ' . number_format($produto['preco'], 2, ',', '.') . '</p>';
                            echo '</a>';
                        }
                    } else {
                        echo "<p>Nenhum produto disponível nesta categoria.</p>";
                    }

                    $conn->close();
                    ?>
                </div>
            </div>
        </section>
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
