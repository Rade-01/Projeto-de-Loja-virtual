<?php
    session_start();

    if (!isset($_SESSION['id_cliente'])) 
        {
            header('Location: login.html');
            exit;
        }

    include_once('config.php');

    $id_cliente = $_SESSION['id_cliente'];
    $id_pedido = (int) ($_GET['id'] ?? 0);

    $stmt = $conn->prepare("SELECT id, valor_frete, valor_total, data_pedido FROM pedidos WHERE id = ? AND id_cliente = ?");
    $stmt->bind_param("ii", $id_pedido, $id_cliente);
    $stmt->execute();
    $pedido = $stmt->get_result()->fetch_assoc();

    if (!$pedido) 
        {
            header('Location: home.php');
            exit;
        }


    $stmt = $conn->prepare("SELECT p.nome_produto, i.quantidade, i.preco_unitario FROM itens_pedido i JOIN produtos p ON p.id = i.id_produto WHERE i.id_pedido = ?");
    $stmt->bind_param("i", $id_pedido);
    $stmt->execute();
    $itens = $stmt->get_result();
?>



<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="index.CSS" rel="stylesheet">
    <title>Pedido realizado</title>
</head>
<body>
    <div class="navibar">
        <span>Olá, <?= htmlspecialchars($_SESSION['nome_cliente']) ?></span>
        <a href="home.php">Início</a>
        <a href="carrinho_compra.php">Carrinho</a>
        <a href="logout.php">Sair</a>
    </div>

    <br>
    <br>

    <div class="confirmacao">
        <h1>Pedido realizado com sucesso!</h1>
        <p>Número do pedido: <strong>#<?= $pedido['id'] ?></strong></p>
        <p>Data: <?= date('d/m/Y H:i', strtotime($pedido['data_pedido'])) ?></p>

        <?php while ($i = $itens->fetch_assoc()): ?>
            <div class="item-carrinho">
                <h2><?= htmlspecialchars($i['nome_produto']) ?></h2>
                <p>Quantidade: <?= $i['quantidade'] ?></p>
                <p>Preço unitário: R$ <?= number_format($i['preco_unitario'], 2, ',', '.') ?></p>
            </div>
        <?php endwhile; ?>

        <p class="resumo">Produtos: R$ <?= number_format($pedido['valor_total'] - $pedido['valor_frete'], 2, ',', '.') ?></p>
        <p class="resumo">Frete: R$ <?= number_format($pedido['valor_frete'], 2, ',', '.') ?></p>
        <p class="preco">Total: R$ <?= number_format($pedido['valor_total'], 2, ',', '.') ?></p>

        <a href="home.php">Continuar comprando</a>
    </div>
</body>
</html>