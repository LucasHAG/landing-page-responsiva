<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin-login.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "iclad");

if (isset($_GET['nome'])) {
    $nomeBusca = trim($_GET['nome']);
    $stmt = $conn->prepare("SELECT * FROM produtos WHERE nome = ? LIMIT 1");
    $stmt->bind_param("s", $nomeBusca);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $produto = $resultado->fetch_assoc();
    } else {
        $mensagem = "Produto não encontrado.";
        $classeMensagem = "erro";
    }
}


if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

$mensagem = "";
$classeMensagem = "";
$produtoEncontrado = false;
$produtoData = [];

if (isset($_GET['nome'])) {
    $nomeBusca = trim($_GET['nome']);
    $stmt = $conn->prepare("SELECT * FROM produtos WHERE nome = ? LIMIT 1");
    $stmt->bind_param("s", $nomeBusca);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $produtoData = $resultado->fetch_assoc();
        $produtoEncontrado = true;
    } else {
        $mensagem = "Produto não encontrado.";
        $classeMensagem = "erro";
    }
}


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST['buscar'])) {
        $nome = $_POST['nome'];
        $stmt = $conn->prepare("SELECT * FROM produtos WHERE nome = ? LIMIT 1");
        $stmt->bind_param("s", $nome);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {
            $produtoData = $resultado->fetch_assoc();
            $produtoEncontrado = true;
        } else {
            $mensagem = "Produto não encontrado.";
            $classeMensagem = "erro";
        }
    }

    if (isset($_POST['deletar'])) {
        $id = $_POST['id'];
        $senhaDigitada = $_POST['senha'];


        $stmtAdmin = $conn->prepare("SELECT senha FROM administrador WHERE id = ?");
        $stmtAdmin->bind_param("i", $_SESSION['admin_id']);
        $stmtAdmin->execute();
        $resultAdmin = $stmtAdmin->get_result();

        if ($resultAdmin->num_rows > 0) {
            $rowAdmin = $resultAdmin->fetch_assoc();
            $senhaCorreta = $rowAdmin['senha'];

if (password_verify($senhaDigitada, $senhaCorreta)) {

                $res = $conn->query("SELECT imagem FROM produtos WHERE id = $id");
                $imgPath = ($res && $res->num_rows > 0) ? $res->fetch_assoc()['imagem'] : "";

                $stmtDel = $conn->prepare("DELETE FROM produtos WHERE id = ?");
                $stmtDel->bind_param("i", $id);

                if ($stmtDel->execute()) {
                    if ($imgPath && file_exists($imgPath)) {
                        unlink($imgPath);
                    }
                    $mensagem = "Produto deletado com sucesso!";
                    $classeMensagem = "sucesso";
                    $produtoEncontrado = false;
                } else {
                    $mensagem = "Erro ao deletar o produto.";
                    $classeMensagem = "erro";
                }
            } else {
                $mensagem = "Senha incorreta. Exclusão cancelada.";
                $classeMensagem = "erro";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Deletar Produto - ICLAD Magazine</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .container-delete {
            max-width: 600px;
            margin: 45px auto;
            padding: 40px;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            font-size: 18px;
            text-align: center;
        }

        .container-delete h2 {
            color: #4161d3;
            margin-bottom: 25px;
        }

        .form-delete input {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            border-radius: 8px;
            border: 1px solid #ccc;
            margin-bottom: 20px;
        }

        .form-delete button {
            background-color: #f44336;
            color: white;
            font-weight: bold;
            border: none;
            padding: 14px;
            width: 100%;
            border-radius: 8px;
            font-size: 18px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .form-delete button:hover {
            background-color: #c62828;
        }

        .produto-info {
            background-color: #f5f5f5;
            border-radius: 10px;
            padding: 20px;
            text-align: left;
            margin-bottom: 20px;
        }

        .produto-info p {
            margin: 6px 0;
        }

        .produto-info img {
            max-width: 100%;
            margin-top: 10px;
            border-radius: 8px;
        }

        .mensagem {
            font-weight: bold;
            margin-top: 20px;
        }

        .mensagem.sucesso {
            color: green;
        }

        .mensagem.erro {
            color: red;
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

<main class="main-delete-produto">
    <div class="container-delete">
        <h2>Deletar Produto</h2>


        <form method="POST" class="form-delete">
            <input type="text" name="nome" placeholder="Digite o nome do produto" required>
            <button type="submit" name="buscar">Buscar Produto</button>
        </form>


        <?php if ($produtoEncontrado): ?>
            <div class="produto-info">
                <p><strong>ID:</strong> <?= htmlspecialchars($produtoData['id']) ?></p>
                <p><strong>Nome:</strong> <?= htmlspecialchars($produtoData['nome']) ?></p>
                <p><strong>Preço:</strong> R$ <?= number_format($produtoData['preco'], 2, ',', '.') ?></p>
                <p><strong>Categoria:</strong> <?= htmlspecialchars($produtoData['categoria']) ?></p>
                <img src="<?= $produtoData['imagem'] ?>" alt="Imagem do Produto">
            </div>


            <form method="POST" class="form-delete">
                <input type="hidden" name="id" value="<?= $produtoData['id'] ?>">
                <input type="password" name="senha" placeholder="Confirme sua senha de administrador" required>
                <button type="submit" name="deletar">Confirmar Exclusão</button>
            </form>
        <?php endif; ?>


        <?php if ($mensagem): ?>
            <p class="mensagem <?= $classeMensagem ?>"><?= $mensagem ?></p>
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
