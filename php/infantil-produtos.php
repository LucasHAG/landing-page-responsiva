<?php
$produtos = [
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