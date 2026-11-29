<?php
session_start();
include_once('config.php');

$logado = isset($_SESSION['id_cliente']);

$resultado = $conn->query("SELECT * FROM produtos");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="index.CSS" rel="stylesheet">
    <title>Home</title>
</head>
<body>
    <div class="navibar">
        <?php if ($logado): ?>
            <span>Olá, <?= htmlspecialchars($_SESSION['nome_cliente']) ?></span>
            <?php if (!empty($_SESSION['admin'])): ?>
            <a href="novo_item.php">Cadastrar produto</a>
            <?php endif; ?>
            <a href="carrinho_compra.php">Carrinho</a>
            <a href="logout.php">Sair</a>
        <?php else: ?>
            <a href="carrinho_compra.php">Carrinho</a>
            <a href="login.html">Login</a>
            <a href="cadastro.php">Cadastre-se</a>
        <?php endif; ?> 
    </div>

    <br>
    <br>

    <div class="catalogo">
        <?php if ($resultado->num_rows > 0): ?>
            <?php while ($p = $resultado->fetch_assoc()): ?>
                <div class="produto">
                    <img src="uploads/<?= htmlspecialchars($p['imagem_produto']) ?>" alt="<?= htmlspecialchars($p['nome_produto']) ?>">
                    <h2><?= htmlspecialchars($p['nome_produto']) ?></h2>
                    <p><?= htmlspecialchars($p['descricao_produto']) ?></p>
                    <p class="preco">R$ <?= number_format($p['preco_produto'], 2, ',', '.') ?></p>

                    <?php if ($p['estoque_produto'] > 0): ?>
                        <form method="POST">
                            <input type="hidden" name="id_produto" value="<?= $p['id'] ?>">
                            <input type="number" name="quantidade" value="1" min="1" max="<?= $p['estoque_produto'] ?>">
                            <button type="submit" formaction="confirmar.php">Comprar</button>

                            <br>
                            <br>

                            <button type="submit" formaction="carrinho.php">Adicionar ao carrinho</button>
                        </form>
                    <?php else: ?>
                        <p>Esgotado</p>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>Nenhum produto cadastrado ainda.</p>
        <?php endif; ?>
    </div>
</body>
</html>