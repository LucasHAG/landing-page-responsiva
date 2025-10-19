<?php
$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "iclad";

$conn = new mysqli($host, $usuario, $senha, $banco);
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

// Lista de produtos
$produtos = [
    "cozinha" => [
        ["nome" => "Garrafa Térmica Branca", "preco" => "R$ 35,00", "imagem" => "imgproduto/cozinha/garrafatermicabranca.png"],
        ["nome" => "Garrafa Térmica Preta", "preco" => "R$ 35,00", "imagem" => "imgproduto/cozinha/garrafatermicapreta.png"],
        ["nome" => "Jogo de Copos", "preco" => "R$ 40,00", "imagem" => "imgproduto/cozinha/jogodecopo.png"],
        ["nome" => "Jogo de Facas", "preco" => "R$ 32,90", "imagem" => "imgproduto/cozinha/jogodefaca.png"],
       ["nome" => "Jogo de Talher + Suporte", "preco" => "R$ 45,00", "imagem" => "imgproduto/cozinha/jogodetalher.png"],
      ["nome" => "Jogo de Vasilhas", "preco" => "R$ 10,00", "imagem" => "imgproduto/cozinha/jogodevasilha.png"],
       ["nome" => "Liquidificador Arno", "preco" => "R$ 170,90", "imagem" => "imgproduto/cozinha/liquidificador.png"],
        ["nome" => "Ralador Grande", "preco" => "R$ 28,00", "imagem" => "imgproduto/cozinha/raladorgrande.png"],
       ["nome" => "Caneca de Flores", "preco" => "R$ 10,00", "imagem" => "imgproduto/cozinha/canecaflorida.png"],
      ["nome" => "Caneca Branca", "preco" => "R$ 10,00", "imagem" => "imgproduto/cozinha/canecabranca.png"],
       ["nome" => "Caneca", "preco" => "R$ 10,00", "imagem" => "imgproduto/cozinha/canecalistrada.png"],
    ],
    "cabelo" => [
        ["nome" => "Tintura Colore Hair Fly Preto Azulado", "preco" => "R$ 12,00", "imagem" => "imgproduto/cabelo/tinturacolorepretoazulado.png"],
        ["nome" => "Tintura Cor&Ton Preto Azulado", "preco" => "R$ 15,00", "imagem" => "imgproduto/cabelo/tinturacortonpretoazulado.png"],
       ["nome" => "Coloração Creme Hidratante Oleo Marula Preto", "preco" => "R$ 12,00", "imagem" => "imgproduto/cabelo/coloracaogoldcolor.png"],
        ["nome" => "Salon Line - Coloração Light Color", "preco" => "R$ 20,00", "imagem" => "imgproduto/cabelo/coloracaolightcolor.png"],
        ["nome" => "Coloração Maxton Preto Azulado", "preco" => "R$ 13,00", "imagem" => "imgproduto/cabelo/coloracaomaxton.png"],
       ["nome" => "Creme Para Pentear Cachinhos Sem Nós", "preco" => "R$ 35,00", "imagem" => "imgproduto/cabelo/cremekidscachinhos.png"],
       ["nome" => "Creme Para Pentear Azeite de Oliva", "preco" => "R$ 35,00", "imagem" => "imgproduto/cabelo/cremeazeitedeoliva.png"],
        ["nome" => "Salon Line - Gelatina Super Definição", "preco" => "R$ 45,00", "imagem" => "imgproduto/cabelo/gelatinasupdefinicao.png"],
        ["nome" => "Salon Line - Gelatina Super Volume", "preco" => "R$ 45,00", "imagem" => "imgproduto/cabelo/gelatinasupvolume.png"],
       ["nome" => "DaBelle Abacate Nutritivo Shampoo & Condicionador", "preco" => "R$ 23,00", "imagem" => "imgproduto/cabelo/dabelleabacatenutritivo.png"],
        ["nome" => "DaBelle Hair - Kit Shampoo & Condicionador", "preco" => "R$ 23,00", "imagem" => "imgproduto/cabelo/kitdabellehair.png"],
        ["nome" => "Yamá Expert - Pó Descolorante Platinado", "preco" => "R$ 16,00", "imagem" => "imgproduto/cabelo/podescoloranteplatinado.png"],
    ],
    "infantil" => [
        ["nome" => "Calça Feminina Infantil Rosa", "preco" => "R$ 8,00", "imagem" => "imgproduto/infantil/calcafemininainfantilrosa.png"],
        ["nome" => "Calça Masculina Infantil Azul", "preco" => "R$ 14,00", "imagem" => "imgproduto/infantil/calcamasculinainfantilazul.png"],
        ["nome" => "Calça Masculina Infantil", "preco" => "R$ 14,00", "imagem" => "imgproduto/infantil/calcamasculinainfantil.png"],
        ["nome" => "Camisa Infantil Feminina", "preco" => "R$ 8,00", "imagem" => "imgproduto/infantil/camisainfantilfeminina.png"],
        ["nome" => "Camisa Infantil Masculina", "preco" => "R$ 9,00", "imagem" => "imgproduto/infantil/camisainfantilmasculina.png"],
        ["nome" => "Cueca Infantil Vermelha", "preco" => "R$ 5,00", "imagem" => "imgproduto/infantil/cuecainfantilvermelha.png"],
       ["nome" => "Cueca Infantil Branca", "preco" => "R$ 5,00", "imagem" => "imgproduto/infantil/cuecainfantilbranca.png"],
       ["nome" => "Cueca Infantil Amarela", "preco" => "R$ 5,00", "imagem" => "imgproduto/infantil/cuecainfantilamarela.png"],
       ["nome" => "Cueca Infantil Azul", "preco" => "R$ 5,00", "imagem" => "imgproduto/infantil/cuecainfantilazul.png"],
        ["nome" => "Calcinha Infantil Roxa", "preco" => "R$ 5,00", "imagem" => "imgproduto/infantil/calcinhainfantilroxa.png"],
        ["nome" => "Calcinha Infantil Rosa", "preco" => "R$ 5,00", "imagem" => "imgproduto/infantil/calcinhainfantilrosa.png"],
        ["nome" => "Calcinha Infantil Branca", "preco" => "R$ 5,00", "imagem" => "imgproduto/infantil/calcinhainfantilbranca.png"],
    ],
];

// Inserção
foreach ($produtos as $categoria => $itens) {
    foreach ($itens as $produto) {
        $nome = $produto['nome'];
        $imagem = $produto['imagem'];
        $preco_str = str_replace(['R$', ','], ['', '.'], $produto['preco']);
        $preco = floatval(trim($preco_str));

        $sql = "INSERT INTO produtos (nome, descricao, preco, imagem, categoria)
                VALUES (?, '', ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sdss", $nome, $preco, $imagem, $categoria);

        if ($stmt->execute()) {
            echo "✅ Produto inserido: $nome<br>";
        } else {
            echo "❌ Erro ao inserir $nome: " . $stmt->error . "<br>";
        }

        $stmt->close();
    }
}

$conn->close();
?>
