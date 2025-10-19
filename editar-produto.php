<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin-login.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "iclad");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM produtos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $produto = $resultado->fetch_assoc();
    }
}

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

$produto = [
    'id' => '',
    'nome' => '',
    'preco' => '',
    'descricao' => '',
    'imagem' => 'imagens/sem-imagem.png',
    'categoria' => ''
];

$mensagem = "";
$classeMensagem = "";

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


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['buscar'])) {
        $nomeBusca = trim($_POST['nome_busca']);
        $stmt = $conn->prepare("SELECT * FROM produtos WHERE nome LIKE ? LIMIT 1");
        $like = "%$nomeBusca%";
        $stmt->bind_param("s", $like);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {
            $produto = $resultado->fetch_assoc();
        } else {
            $mensagem = "Produto não encontrado.";
            $classeMensagem = "erro";
        }
    }

    if (isset($_POST['atualizar'])) {
        $id = $_POST['id'];
        $nome = $_POST['nome'];
        $preco = $_POST['preco'];
        $descricao = $_POST['descricao'];
        $categoria = $_POST['categoria'];
        $imagem = $_POST['imagem_atual'];

        if (!empty($_FILES['nova_imagem']['name'])) {
            $imagem_nome = basename($_FILES["nova_imagem"]["name"]);
            $target_dir = "imagens/";
            $target_file = $target_dir . $imagem_nome;

            if (move_uploaded_file($_FILES["nova_imagem"]["tmp_name"], $target_file)) {
                $imagem = $target_file;
            } else {
                $mensagem = "Erro ao enviar a nova imagem.";
                $classeMensagem = "erro";
            }
        }

        $stmt = $conn->prepare("UPDATE produtos SET nome = ?, preco = ?, descricao = ?, imagem = ?, categoria = ? WHERE id = ?");
        $stmt->bind_param("sdsssi", $nome, $preco, $descricao, $imagem, $categoria, $id);

        if ($stmt->execute()) {
            $mensagem = "Produto atualizado com sucesso!";
            $classeMensagem = "sucesso";
        } else {
            $mensagem = "Erro ao atualizar o produto.";
            $classeMensagem = "erro";
        }

        $produto = [
            'id' => $id,
            'nome' => $nome,
            'preco' => $preco,
            'descricao' => $descricao,
            'imagem' => $imagem,
            'categoria' => $categoria
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Produto - ICLAD Magazine</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .container-editar {
            max-width: 1100px;
            margin: 10px auto;
            padding: 30px;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 0 12px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #4161d3;
            margin-bottom: 25px;
        }

        .busca-produto {
            text-align: center;
            margin-bottom: 30px;
        }

        .busca-produto input {
            padding: 10px;
            width: 300px;
            font-size: 16px;
            border-radius: 6px;
            border: 1px solid #ccc;
            margin-right: 10px;
        }

        .busca-produto button {
            padding: 10px 20px;
            font-size: 16px;
            background-color: #4161d3;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .busca-produto button:hover {
            background-color: #2f47b8;
        }

        .edicao-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 50px;
        }

        .form-edicao {
            flex: 1;
            min-width: 300px;
        }

        .form-edicao input,
        .form-edicao textarea,
        .form-edicao select {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        .form-edicao textarea {
            resize: vertical;
            min-height: 80px;
        }

        .preview-edicao {
            width: 250px;
            text-align: center;
        }

        .preview-edicao img {
            width: 100%;
            border-radius: 10px;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
            margin-bottom: 10px;
        }

        .btn-atualizar {
            display: block;
            margin: 30px auto 10px;
            padding: 14px 40px;
            font-size: 18px;
            background-color: #4161d3;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn-atualizar:hover {
            background-color: #2f47b8;
        }

        .mensagem {
            text-align: center;
            font-weight: bold;
            margin-top: 10px;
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

<main class="container-editar">
    <h2>Editar Produto</h2>

    <div class="busca-produto">
        <form method="POST">
            <input type="text" name="nome_busca" placeholder="Digite o nome do produto" required>
            <button type="submit" name="buscar">Buscar Produto</button>
        </form>
    </div>

    <form method="POST" enctype="multipart/form-data">
        <div class="edicao-container">

            <div class="form-edicao">
                <input type="hidden" name="id" value="<?= htmlspecialchars($produto['id']) ?>">
                <input type="hidden" name="imagem_atual" value="<?= htmlspecialchars($produto['imagem']) ?>">

                <input type="text" name="nome" value="<?= htmlspecialchars($produto['nome']) ?>" placeholder="Nome" required>
                <input type="number" step="0.01" name="preco" value="<?= htmlspecialchars($produto['preco']) ?>" placeholder="Preço" required>
                <textarea name="descricao" placeholder="Descrição"><?= htmlspecialchars($produto['descricao']) ?></textarea>

                <select name="categoria" required>
                    <option value="">Selecione a Categoria</option>
                    <?php
                    $cat_query = $conn->query("SELECT DISTINCT categoria FROM produtos");
                    while ($row = $cat_query->fetch_assoc()):
                        $selected = $row['categoria'] === $produto['categoria'] ? "selected" : "";
                        echo "<option value='".htmlspecialchars($row['categoria'])."' $selected>".htmlspecialchars($row['categoria'])."</option>";
                    endwhile;
                    ?>
                </select>

                <input type="file" name="nova_imagem" accept="image/*" onchange="mostrarPreview(this)">
            </div>


            <div class="preview-edicao">
                <h4>Pré-visualização</h4>
                <img id="preview" src="<?= htmlspecialchars($produto['imagem']) ?>" alt="Preview">
                <p style="font-weight: bold; color: #4161d3;"><?= htmlspecialchars($produto['nome']) ?: 'Nome do Produto' ?></p>
                <p style="color: #444;">R$ <?= $produto['preco'] ? number_format($produto['preco'], 2, ',', '.') : '0,00' ?></p>
            </div>
        </div>

        <button type="submit" name="atualizar" class="btn-atualizar">Atualizar Produto</button>

        <?php if ($mensagem): ?>
            <p class="mensagem <?= $classeMensagem ?>"><?= $mensagem ?></p>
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
function mostrarPreview(input) {
    const file = input.files[0];
    const img = document.getElementById("preview");

    if (file && file.type.startsWith("image/")) {
        const reader = new FileReader();
        reader.onload = function(e) {
            img.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
}
</script>

</body>
</html>
