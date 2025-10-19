<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ICLAD Magazine</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<?php
session_start();

if (isset($_SESSION['admin_id'])) {
    include "php/header-admin.php";
} elseif (isset($_SESSION['usuario_id'])) {
    include "php/header-user.php";
} else {
    include "php/header.php";
}
?>

    <main>

        <div class="slider-container">
            <div class="slider">
                <div class="slide">
                    <img src="imagens/slide1.jpeg" alt="Imagem 1">
                </div>
                <div class="slide">
                    <img src="imagens/slide2.jpeg" alt="Imagem 2">
                </div>
                <div class="slide">
                    <img src="imagens/slide3.jpeg" alt="Imagem 3">
                </div>
            </div>

            <a class="prev" onclick="moveSlide(-1)">&#10094;</a>
            <a class="next" onclick="moveSlide(1)">&#10095;</a>
        </div>

        <div class="main-bottom"></div>

    </main>

    <section class="produto-section">
        <div class="produto-box">
            <h2><a href="cozinha.php" style="text-decoration: none; color: inherit;" 
                onmouseover="this.style.textDecoration='underline'" 
                onmouseout="this.style.textDecoration='none'">COZINHA</a></h2>
            <div id="cozinha-produtos" class="produtos-container">
                <!-- Produtos de Cozinha aparecem aqui -->
            </div>
        </div>
    </section>
   
    <section class="produto-section">
        <div class="produto-box">
            <h2><a href="cabelo.php" style="text-decoration: none; color: inherit;" 
                onmouseover="this.style.textDecoration='underline'" 
                onmouseout="this.style.textDecoration='none'">PRODUTOS DE CABELO</a></h2>
            <div id="cabelo-produtos" class="produtos-container">
                <!-- Produtos de cabelo aparecem aqui -->
            </div>
        </div>
    </section>

    <section class="produto-section">
        <div class="produto-box">
            <h2><a href="infantil.php" style="text-decoration: none; color: inherit;" 
                onmouseover="this.style.textDecoration='underline'" 
                onmouseout="this.style.textDecoration='none'">ROUPA INFANTIL</a></h2>
            <div id="infantil-produtos" class="produtos-container">
                <!-- Roupas Infantis aparecem aqui -->
            </div>
        </div>
    </section>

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