<?php
$produtos = [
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
];

shuffle($produtos);
$produtos = array_slice($produtos, 0, 5);

foreach ($produtos as $produto) {
    $nomeUrl = urlencode($produto['nome']);
    echo "<a href='produto.php?nome={$nomeUrl}' class='produto-link' style='text-decoration: none; color: inherit; display: block;'>";
    echo "<div class='produto'>";
    echo "<img src='{$produto['imagem']}' alt='{$produto['nome']}'>";
    echo "<h3>{$produto['nome']}</h3>";
    echo "<p>{$produto['preco']}</p>";
    echo "</div>";
    echo "</a>";
}
?>