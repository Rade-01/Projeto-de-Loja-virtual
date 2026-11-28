<?php
    session_start();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id_produto'], $_POST['quantidade'])) 
    {
        header('Location: home.php');
        exit;
    }

    $id_produto = (int) $_POST['id_produto'];
    $quantidade = (int) $_POST['quantidade'];

    if ($id_produto < 1 || $quantidade < 1) 
    {
        header('Location: home.php');
        exit;
    }

    if (!isset($_SESSION['carrinho'])) 
    {
        $_SESSION['carrinho'] = [];
    }

    if (isset($_SESSION['carrinho'][$id_produto])) 
    {
        $_SESSION['carrinho'][$id_produto] += $quantidade;
    }
    else 
    {
        $_SESSION['carrinho'][$id_produto] = $quantidade;
    }

    header('Location: carrinho_compra.php');
    exit;
?>