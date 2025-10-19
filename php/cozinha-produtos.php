<?php
$produtos = [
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