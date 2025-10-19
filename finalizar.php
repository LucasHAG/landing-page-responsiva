<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "iclad");
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

$carrinho = $_SESSION['carrinho'] ?? [];
$produtos = [];
$cupons = [];
$total = 0;

if (!empty($carrinho)) {
    $ids = implode(",", array_keys($carrinho));
    $sql = "SELECT * FROM produtos WHERE id IN ($ids)";
    $resultado = $conn->query($sql);

    while ($row = $resultado->fetch_assoc()) {
        $id = $row['id'];
        $qtd = $carrinho[$id];
        $row['quantidade'] = $qtd;
        $row['subtotal'] = $qtd * $row['preco'];
        $total += $row['subtotal'];
        $produtos[] = $row;
    }
}

$usuario_id = $_SESSION['usuario_id'];

$stmt = $conn->prepare("SELECT * FROM cupons WHERE usuario_id = ? AND valido = 1 AND usado = 0");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$resultadoCupons = $stmt->get_result();

while ($row = $resultadoCupons->fetch_assoc()) {
    $cupons[] = $row;
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Finalizar Pedido - ICLAD Magazine</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .finalizar-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 30px;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            font-size: 18px;
        }

        .finalizar-container h2 {
            text-align: center;
            color: #4161d3;
            margin-bottom: 30px;
            font-size: 26px;
        }

        .resumo-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            border-bottom: 1px solid #ccc;
            padding-bottom: 10px;
        }

        .resumo-total {
            text-align: right;
            font-size: 20px;
            font-weight: bold;
            margin-top: 20px;
            color: #222;
        }

        .entrega-opcao, .pagamento-opcao {
            margin-top: 30px;
        }

        .entrega-opcao label, .pagamento-opcao label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
            color: #333;
        }

        .entrega-info {
            margin-top: 10px;
            display: none;
        }

        .entrega-info input {
            display: block;
            margin-bottom: 10px;
            padding: 10px;
            width: 100%;
            font-size: 18px;
        }

        .pagamento-opcao select {
            width: 100%;
            padding: 12px;
            font-size: 18px;
            margin-bottom: 15px;
        }

        #cartao-info input {
            display: block;
            width: 100%;
            padding: 12px;
            font-size: 18px;
            margin-bottom: 12px;
        }

        #parcelamento {
            margin-top: 15px;
        }

        #parcelamento select {
            width: 100%;
            padding: 12px;
            font-size: 18px;
        }

        .btn-confirmar {
            display: block;
            margin: 40px auto 0;
            padding: 14px 40px;
            background-color: #4161d3;
            color: white;
            font-size: 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .btn-confirmar:hover {
            background-color: #2f47b8;
        }
    </style>
</head>
<body>

<?php include "php/header-user.php"; ?>

<main>
    <div class="finalizar-container">
        <h2>Resumo do Pedido</h2>

        <?php if (empty($produtos)): ?>
            <p style="text-align:center;">Seu carrinho está vazio.</p>
        <?php else: ?>
            <?php foreach ($produtos as $p): ?>
                <div class="resumo-item">
                    <span><?= htmlspecialchars($p['nome']) ?> x <?= $p['quantidade'] ?></span>
                    <span>R$ <?= number_format($p['subtotal'], 2, ',', '.') ?></span>
                </div>
            <?php endforeach; ?>

            <p class="resumo-total"><span id="total">Total: R$ <?= number_format($total, 2, ',', '.') ?></span></p>
            <p id="mensagem-frete"></p>

            <form action="php/processar-pedido.php" method="POST">

                <div class="entrega-opcao">
                    <label>Forma de Entrega:</label>
                    <input type="radio" name="entrega" value="loja" checked onclick="toggleEntrega(false)"> Buscar na Loja
                    <input type="radio" name="entrega" value="entrega" onclick="toggleEntrega(true)"> Entrega em Casa

                    <div class="entrega-info" id="entrega-info">
                        <input type="text" name="endereco" placeholder="Endereço de entrega">
                        <input type="text" name="bairro" placeholder="Bairro">
                        <input type="text" name="cidade" placeholder="Cidade">
                        <input type="text" name="telefone" placeholder="Telefone para contato">
                    </div>
                </div>

                <div class="pagamento-opcao">
                    <label>Forma de Pagamento:</label>
                    <select name="pagamento" id="pagamento" required onchange="verificarFormaPagamento()">
                        <option value="">Selecione</option>
                        <option value="dinheiro">Dinheiro (somente para retirada)</option>
                        <option value="pix">Pix</option>
                        <option value="debito">Cartão de Débito</option>
                        <option value="credito">Cartão de Crédito</option>
                    </select>


                    <div id="cartao-info" style="display: none;">
                        <input type="text" name="numero_cartao" placeholder="Número do Cartão">
                        <input type="text" name="nome_cartao" placeholder="Nome no Cartão">
                        <div style="display: flex; gap: 15px;">
                            <input type="text" name="validade_cartao" placeholder="Validade (MM/AA)">
                            <input type="text" name="cvv" placeholder="CVV">
                        </div>
                    </div>

                    <div id="parcelamento" style="display: none;">
                        <label>Parcelamento:</label>
                        <select name="parcelas">
                            <option value="1">1x sem juros</option>
                            <option value="2">2x sem juros</option>
                            <option value="3">3x sem juros</option>
                        </select>
                    </div>
                </div>

                <?php if (!empty($cupons)): ?>
                    <div class="pagamento-opcao">
                        <label for="cupom">Aplicar Cupom:</label>
                        <select name="cupom" id="cupom" onchange="atualizarTotal()">
                            <option value="">Não aplicar cupom</option>
                            <?php foreach ($cupons as $cupom): ?>
                                <option 
                                    value="<?= htmlspecialchars($cupom['codigo']) ?>" 
                                    data-tipo="<?= $cupom['tipo'] ?>" 
                                    data-porcentagem="<?= $cupom['porcentagem'] ?>" 
                                    data-minimo="<?= $cupom['valor_minimo'] ?>"
                                    <?= $cupom['tipo'] === 'frete_gratis' && !isset($_POST['entrega']) || $cupom['usado'] ? 'disabled' : '' ?>
                                >
                                    <?= htmlspecialchars($cupom['codigo']) ?> 
                                    (<?= $cupom['tipo'] === 'desconto' ? $cupom['porcentagem'].'% off' : 'Frete Grátis' ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>


<p id="mensagem-frete"></p>


                <button type="submit" class="btn-confirmar">Confirmar Pedido</button>
            </form>
        <?php endif; ?>
    </div>
</main>

<script>
function toggleEntrega(ativa) {

    const cuponsFreteGratis = document.getElementById("cupons-frete");
    cuponsFreteGratis.style.display = ativa ? "block" : "none";
    atualizarTotal();
}

function atualizarTotal() {
    let total = <?= $total ?>;
    let mensagemFrete = "";


    const entregaEmCasa = document.querySelector('input[name="entrega"]:checked').value === 'entrega';
    const cupomSelecionado = document.getElementById("cupom").value;

    if (entregaEmCasa) {
        total += 10;
        mensagemFrete = "R$ 10,00 adicionados ao total por conta do frete (Entrega em Casa).";
    }


    if (cupomSelecionado) {
        const cupom = document.querySelector(`#cupom option[value="${cupomSelecionado}"]`);
        const tipoCupom = cupom.getAttribute('data-tipo');
        const porcentagem = parseFloat(cupom.getAttribute('data-porcentagem'));
        const valorMinimo = parseFloat(cupom.getAttribute('data-minimo'));

        if (tipoCupom === 'desconto') {
            total -= (total * porcentagem) / 100;
        }


        mensagemFrete += tipoCupom === 'frete_gratis' ? " Frete grátis aplicado!" : ` Desconto de ${porcentagem}% aplicado!`;
    }


    document.getElementById("total").innerText = `Total: R$ ${total.toFixed(2).replace('.', ',')}`;
    document.getElementById("mensagem-frete").innerText = mensagemFrete;
}

function toggleEntrega(ativa) {
    document.getElementById("entrega-info").style.display = ativa ? "block" : "none";
}

function verificarFormaPagamento() {
    const tipo = document.getElementById("pagamento").value;
    const cartaoInfo = document.getElementById("cartao-info");
    const parcelamento = document.getElementById("parcelamento");

    if (tipo === "credito" || tipo === "debito") {
        cartaoInfo.style.display = "block";
    } else {
        cartaoInfo.style.display = "none";
    }

    if (tipo === "credito") {
        parcelamento.style.display = "block";
    } else {
        parcelamento.style.display = "none";
    }
}
</script>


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
