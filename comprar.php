<?php
    session_start();

    if (!isset($_SESSION['id_cliente']))
        {
            header('Location: login.html');
            exit;
        }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id_produto'], $_POST['quantidade'])){
        header('Location: home.php');
        exit;
    }
    

    include_once('config.php');

    $id_cliente = $_SESSION['id_cliente'];
    $id_produto = (int) $_POST['id_produto'];
    $quantidade = (int) $_POST['quantidade'];

    if ($quantidade < 1)
        {
            echo "<script>alert('Quantidade inválida!'); window.location = 'home.php'; </script>";
            exit;
        }



    $conn->begin_transaction();

    try {

    $stmt = $conn->prepare("SELECT preco_produto, estoque_produto FROM produtos WHERE id = ? FOR UPDATE");
    $stmt->bind_param("i", $id_produto);
    $stmt->execute();

    $produto = $stmt->get_result()->fetch_assoc();

    if (!$produto) {
        throw new Exception("Produto não encontrado!");
    }
    if ($produto['estoque_produto'] < $quantidade){
        throw new Exception("Produto fora de estoque!");
    }

    $preco = $produto['preco_produto'];
    $preco_total = $preco * $quantidade;

    $stmt = $conn->prepare("INSERT INTO pedidos (id_cliente, valor_total) VALUES (?, ?)");
    $stmt->bind_param("id", $_SESSION['id_cliente'], $preco_total);
    $stmt->execute();

    $id_pedido = $conn->insert_id;

    $stmt = $conn->prepare("INSERT INTO itens_pedido (id_pedido, id_produto, quantidade, preco_unitario) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiid", $id_pedido, $id_produto, $quantidade, $preco);
    $stmt->execute();

    $stmt = $conn->prepare("UPDATE produtos SET estoque_produto = estoque_produto - ? WHERE id = ?");
    $stmt->bind_param("ii", $quantidade, $id_produto);
    $stmt->execute();

    $conn->commit();

    echo "<script>alert('Pedido realizado com sucesso!'); window.location = 'home.php';</script>";

    } catch (Exception $e) {
    $conn->rollback();
    echo "<script>alert('Não foi possível finalizar o pedido.'); window.location = 'home.php';</script>";
}

    
?>