<?php
session_start();
$termo = isset($_GET['q']) ? htmlspecialchars(trim($_GET['q'])) : '';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Resultado da Pesquisa - ICLAD Magazine</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .produtos-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
            margin-bottom: 30px;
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
            <h2>Resultado da Pesquisa por: "<?php echo $termo; ?>"</h2>
            <div class="produtos-container">
                <?php
                if ($termo === '') {
                    echo "<p>Digite algo para pesquisar.</p>";
                } else {
                    $conn = new mysqli("localhost", "root", "", "iclad");
                    if ($conn->connect_error) {
                        die("Erro na conexão: " . $conn->connect_error);
                    }

                    $sql = "SELECT * FROM produtos 
                            WHERE nome LIKE ? OR descricao LIKE ? 
                            ORDER BY nome ASC";
                    $like = '%' . $termo . '%';
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("ss", $like, $like);
                    $stmt->execute();
                    $resultado = $stmt->get_result();

                    if ($resultado->num_rows > 0) {
                        while ($produto = $resultado->fetch_assoc()) {
                            echo '<a class="produto" href="produto.php?nome=' . urlencode($produto['nome']) . '">';
                            echo '  <img src="' . htmlspecialchars($produto['imagem']) . '" alt="' . htmlspecialchars($produto['nome']) . '">';
                            echo '  <h3>' . htmlspecialchars($produto['nome']) . '</h3>';
                            echo '  <p>R$ ' . number_format($produto['preco'], 2, ',', '.') . '</p>';
                            echo '</a>';
                        }
                    } else {
                        echo "<p>Nenhum produto encontrado.</p>";
                    }

                    $stmt->close();
                    $conn->close();
                }
                ?>
            </div>
        </div>
    </section>
</main>

<footer>
    <!-- seu footer aqui (não alterado) -->
</footer>

<script src="js/script.js"></script>
</body>
</html>