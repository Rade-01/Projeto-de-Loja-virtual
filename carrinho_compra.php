<?php
session_start();
include_once('config.php');
include_once('funcoes.php');

$logado = isset($_SESSION['id_cliente']);


if (isset($_POST['remover'])) 
    {
        unset($_SESSION['carrinho'][(int) $_POST['remover']]);
        header('Location: carrinho_compra.php');
        exit;
    }

$lista = $_SESSION['carrinho'] ?? [];
$itens = buscar_itens($conn, $lista);

$total = 0;
foreach ($itens as $i) 
    {
        $total += $i['subtotal'];
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="index.CSS" rel="stylesheet">
    <title>Carrinho</title>
</head>
<body>
    <div class="navibar">
        <?php if ($logado): ?>
            <span>Olá, <?= htmlspecialchars($_SESSION['nome_cliente']) ?></span>
            <a href="home.php">Início</a>
            <a href="logout.php">Sair</a>
        <?php else: ?>
            <a href="home.php">Início</a>
            <a href="login.html">Login</a>
            <a href="cadastro.php">Cadastre-se</a>
        <?php endif; ?>
    </div>

    <br>
    <br>

    <div class="carrinho">
        <h1>Meu carrinho</h1>

        <?php if (count($itens) > 0): ?>
            <?php foreach ($itens as $i): ?>
                <div class="item-carrinho">
                    <h2><?= htmlspecialchars($i['nome_produto']) ?></h2>
                    <p>Quantidade: <?= $i['quantidade'] ?></p>
                    <p>Preço unitário: R$ <?= number_format($i['preco_produto'], 2, ',', '.') ?></p>
                    <p>Subtotal: R$ <?= number_format($i['subtotal'], 2, ',', '.') ?></p>

                    <form action="carrinho_compra.php" method="POST">
                        <input type="hidden" name="remover" value="<?= $i['id'] ?>">
                        <button type="submit">Remover</button>
                    </form>
                </div>
            <?php endforeach; ?>

            <p class="preco">Total: R$ <?= number_format($total, 2, ',', '.') ?></p>

            <form action="confirmar.php" method="POST">
                <input type="hidden" name="origem" value="carrinho">
                <button type="submit">Finalizar compra</button>
            </form>
        <?php else: ?>
            <p>Seu carrinho está vazio.</p>
        <?php endif; ?>

        <br>
        <br>
        
        <button type="button" onclick="window.location.href='home.php'">Continuar Comprando</button>
    </div>
</body>
</html>