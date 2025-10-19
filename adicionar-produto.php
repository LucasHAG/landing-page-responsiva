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

$mensagem = "";
$classeMensagem = "";

$categorias = [];
$cat_query = $conn->query("SELECT DISTINCT categoria FROM produtos");
while ($row = $cat_query->fetch_assoc()) {
    $categorias[] = $row['categoria'];
}


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = $_POST['nome'];
    $preco = $_POST['preco'];
    $descricao = $_POST['descricao'] ?? "";
    $categoria = $_POST['categoria'];
    $imagem = "";

    if (!empty($_FILES['imagem']['name'])) {
        $imagem_nome = basename($_FILES["imagem"]["name"]);
        $categoria_pasta = strtolower(preg_replace("/[^a-zA-Z0-9]/", "_", $categoria));
        
        $target_dir = "imgproduto/" . $categoria_pasta . "/";
        
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }
        
        $target_file = $target_dir . $imagem_nome;
        
        if (move_uploaded_file($_FILES["imagem"]["tmp_name"], $target_file)) {
            $imagem = $target_file;
        } else {
            $mensagem = "Erro ao enviar a imagem.";
            $classeMensagem = "erro";
        }

    }

    if ($imagem) {
        $stmt = $conn->prepare("INSERT INTO produtos (nome, preco, descricao, imagem, categoria) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sdsss", $nome, $preco, $descricao, $imagem, $categoria);

        if ($stmt->execute()) {
            $mensagem = "Produto adicionado com sucesso!";
            $classeMensagem = "sucesso";
        } else {
            $mensagem = "Erro ao adicionar produto.";
            $classeMensagem = "erro";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Adicionar Produto - ICLAD Magazine</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-container-add {
            max-width: 600px;
            padding: 20px 0;
            font-size: 18px;
        }

        .form-group-add {
            margin-bottom: 20px;
        }

        .form-group-add input,
        .form-group-add textarea,
        .form-group-add select {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        .form-group-add textarea {
            resize: vertical;
            min-height: 10px;
        }

        .btn-submit-add {
            background-color: #4161d3;
            color: white;
            font-weight: bold;
            border: none;
            padding: 14px 30px;
            border-radius: 8px;
            font-size: 18px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            display: block;
            margin: 40px auto 50px;
        }

        .btn-submit-add:hover {
            background-color: #2f47b8;
            transform: scale(1.05);
        }

        .mensagem-add {
            text-align: center;
            font-weight: bold;
            margin-top: 20px;
        }

        .mensagem-add.sucesso {
            color: green;
        }

        .mensagem-add.erro {
            color: red;
        }

        .preview-wrapper {
            width: 205px;
            height: 330px;
            background: url('imagens/sem-imagem.png') center center no-repeat;
            background-size: cover;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .preview-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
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

<main class="main-add-produtos">
    <h2 style="text-align: center; color: #4161d3; margin: 40px 0 20px;">Adicionar Novo Produto</h2>

    <div style="display: flex; justify-content: center; align-items: flex-start; gap: 40px; flex-wrap: wrap; max-width: 1200px; margin: auto;">
        

        <form id="form-produto" method="POST" enctype="multipart/form-data" style="flex: 1; min-width: 320px; max-width: 500px;">
            <div class="form-container-add" style="box-shadow: none;">
                <div class="form-group-add">
                    <input type="text" name="nome" placeholder="Nome do Produto" required oninput="atualizarPreviewNome(this.value)">
                </div>

                <div class="form-group-add">
                    <input type="number" name="preco" step="0.01" placeholder="Preço" required oninput="atualizarPreviewPreco(this.value)">
                </div>

                <div class="form-group-add">
                    <textarea name="descricao" placeholder="Descrição (opcional)"></textarea>
                </div>

                <div class="form-group-add">
                    <label style="font-weight: bold;">Imagem:</label>
                    <input type="file" name="imagem" accept="image/*" required onchange="mostrarImagemProduto(this)">
                </div>

                <div class="form-group-add">
                    <select name="categoria" required>
                        <option value="">Selecione a Categoria</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <?php if ($mensagem): ?>
                    <p class="mensagem-add <?= $classeMensagem ?>"><?= $mensagem ?></p>
                <?php endif; ?>
            </div>
        </form>


        <div style="display: flex; flex-direction: column; align-items: center;">
            <h3 style="margin-bottom: 15px;">Visualização do Produto</h3>
            <div class="preview-wrapper">
                <img id="preview-produto" src="imagens/sem-imagem.png" alt="Imagem do Produto">
            </div>
            <p id="preview-nome" style="font-weight: bold; font-size: 16px; color: #4161d3; margin-top: 10px;">Nome do Produto</p>
            <p id="preview-preco" style="font-size: 15px; color: #444;">R$ 0,00</p>
        </div>
    </div>


    <button type="submit" form="form-produto" class="btn-submit-add">Criar Produto</button>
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
function atualizarPreviewNome(nome) {
    document.getElementById("preview-nome").textContent = nome || "Nome do Produto";
}

function atualizarPreviewPreco(valor) {
    const preco = parseFloat(valor);
    document.getElementById("preview-preco").textContent = valor ? "R$ " + preco.toFixed(2).replace(".", ",") : "R$ 0,00";
}

function mostrarImagemProduto(input) {
    const file = input.files[0];
    const img = document.getElementById("preview-produto");

    if (file && file.type.startsWith("image/")) {
        const reader = new FileReader();
        reader.onload = function(e) {
            img.src = e.target.result;
        };
        reader.readAsDataURL(file);
    } else {
        img.src = "imagens/sem-imagem.png";
    }
}
</script>

</body>
</html>
