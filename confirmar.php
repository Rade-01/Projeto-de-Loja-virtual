<?php
session_start();

if (!isset($_SESSION['id_cliente'])) {
    header('Location: login.html');
    exit;
}

include_once('config.php');
include_once('funcoes.php');

$id_cliente = $_SESSION['id_cliente'];
$origem = (isset($_POST['origem']) && $_POST['origem'] === 'carrinho') ? 'carrinho' : 'direto';
$voltar = ($origem === 'carrinho') ? 'carrinho_compra.php' : 'home.php';


if ($origem === 'carrinho') {
    $lista = $_SESSION['carrinho'] ?? [];
} elseif (isset($_POST['id_produto'], $_POST['quantidade']) && (int) $_POST['quantidade'] >= 1) {
    $lista = [(int) $_POST['id_produto'] => (int) $_POST['quantidade']];
} else {
    header('Location: home.php');
    exit;
}

$itens = buscar_itens($conn, $lista);

if (count($itens) === 0) {
    header('Location: ' . $voltar);
    exit;
}

$total = 0;
$sem_estoque = false;
foreach ($itens as $i) {
    $total += $i['subtotal'];
    if ($i['quantidade'] > $i['estoque_produto']) {
        $sem_estoque = true;
    }
}


$stmt = $conn->prepare("SELECT rua, casa, bairro, cidade, estado, cep FROM cliente WHERE id = ?");
$stmt->bind_param("i", $id_cliente);
$stmt->execute();
$end = $stmt->get_result()->fetch_assoc();

$frete = calcular_frete($end['cep']);
$valor_frete = $frete['valor'] ?? 0;
$total_final = $total + $valor_frete;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="index.CSS" rel="stylesheet">
    <title>Confirmar pedido</title>
</head>
<body>
    <div class="navibar">
        <span>Olá, <?= htmlspecialchars($_SESSION['nome_cliente']) ?></span>
        <a href="carrinho_compra.php">Carrinho</a>
        <a href="logout.php">Sair</a>
    </div>

    <br>
    <br>

    <div class="confirmacao">
        <h1>Confirme seu pedido</h1>

        <?php foreach ($itens as $i): ?>
            <div class="item-carrinho">
                <h2><?= htmlspecialchars($i['nome_produto']) ?></h2>
                <p>Quantidade: <?= $i['quantidade'] ?></p>
                <p>Preço unitário: R$ <?= number_format($i['preco_produto'], 2, ',', '.') ?></p>
                <p>Subtotal: R$ <?= number_format($i['subtotal'], 2, ',', '.') ?></p>
            </div>
        <?php endforeach; ?>

        <p class="resumo">Produtos: R$ <?= number_format($total, 2, ',', '.') ?></p>

        <?php if ($frete !== null): ?>
            <p class="resumo">Frete (<?= htmlspecialchars($frete['regiao']) ?>): R$ <?= number_format($frete['valor'], 2, ',', '.') ?></p>
        <?php endif; ?>

        <p class="preco">Total: R$ <?= number_format($total_final, 2, ',', '.') ?></p>

        <h2>Entrega</h2>
        <p>
            <?= htmlspecialchars($end['rua']) ?>, <?= htmlspecialchars($end['casa']) ?><br>
            <?= htmlspecialchars($end['bairro']) ?> - <?= htmlspecialchars($end['cidade']) ?>/<?= htmlspecialchars($end['estado']) ?><br>
            CEP <?= htmlspecialchars($end['cep']) ?>
        </p>

        <?php if ($sem_estoque): ?>
            <p>Algum item tem quantidade maior que o estoque disponível. Volte e ajuste o pedido.</p>
        <?php elseif ($frete === null): ?>
            <p>Não foi possível calcular o frete para o CEP do seu cadastro.</p>
        <?php else: ?>
            <form action="comprar.php" method="POST">
                <input type="hidden" name="origem" value="<?= $origem ?>">
                <?php if ($origem === 'direto'): ?>
                    <input type="hidden" name="id_produto" value="<?= $itens[0]['id'] ?>">
                    <input type="hidden" name="quantidade" value="<?= $itens[0]['quantidade'] ?>">
                <?php endif; ?>
                <button type="submit">Confirmar pedido</button>
            </form>
        <?php endif; ?>

        <br>
        <a href="<?= $voltar ?>">Voltar</a>
    </div>
</body>
</html>