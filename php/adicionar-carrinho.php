<?php
session_start();


if (isset($_POST['id'], $_POST['quantidade'])) {
    $produto_id = $_POST['id'];
    $quantidade = max(1, intval($_POST['quantidade']));


    if (!isset($_SESSION['carrinho'])) {
        $_SESSION['carrinho'] = [];
    }


    if (isset($_SESSION['carrinho'][$produto_id])) {
        $_SESSION['carrinho'][$produto_id] += $quantidade;
    } else {
        $_SESSION['carrinho'][$produto_id] = $quantidade;
    }


    header("Location: ../carrinho.php");
    exit();
} else {
    echo "Erro ao adicionar ao carrinho.";
}