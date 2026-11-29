<?php
    session_start();
    class ErroCompra extends Exception {}

    if (!isset($_SESSION['id_cliente']))
        {
            header('Location: login.html');
            exit;
        }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') 
        {
            header('Location: home.php');
            exit;
        }
    

    include_once('config.php');
    include_once('funcoes.php');

    $id_cliente = $_SESSION['id_cliente'];
    $origem = (isset($_POST['origem']) && $_POST['origem'] === 'carrinho') ? 'carrinho' : 'direto';
    $voltar = ($origem === 'carrinho') ? 'carrinho_compra.php' : 'home.php';
    
    if ($origem === 'carrinho') 
        {
            $lista = $_SESSION['carrinho'] ?? [];
        } 
    elseif (isset($_POST['id_produto'], $_POST['quantidade'])) 
        {
            $lista = [(int) $_POST['id_produto'] => (int) $_POST['quantidade']];
        } 
    else 
        {
            header('Location: home.php');
            exit;
        }

    if (count($lista) === 0) 
        {
            echo "<script>alert('Nenhum produto para comprar!'); window.location = 'home.php';</script>";
            exit;
        }

    foreach ($lista as $qtd) 
        {
            if ($qtd < 1) 
                {
                    echo "<script>alert('Quantidade inválida!'); window.location = '$voltar';</script>";
                    exit;
                }
        }

    ksort($lista);



    $conn->begin_transaction();

    try {

    $itens = [];
    $preco_total = 0;

    $stmt = $conn->prepare("SELECT nome_produto, preco_produto, estoque_produto FROM produtos WHERE id = ? FOR UPDATE");

    foreach ($lista as $id_produto => $quantidade) 
        {
            $stmt->bind_param("i", $id_produto);
            $stmt->execute();
            $produto = $stmt->get_result()->fetch_assoc();

            if (!$produto) 
                {
                    throw new ErroCompra("Um dos produtos não existe mais.");
                }
            if ($produto['estoque_produto'] < $quantidade) 
                {
                    throw new ErroCompra("Estoque insuficiente para " . $produto['nome_produto'] . " (restam " . $produto['estoque_produto'] . ").");
                }

            $itens[] = [
            'id' => $id_produto,
            'quantidade' => $quantidade,
            'preco' => $produto['preco_produto']
            ];
            $preco_total += $produto['preco_produto'] * $quantidade;
        }

        $stmt = $conn->prepare("SELECT cep FROM cliente WHERE id = ?");
        $stmt->bind_param("i", $id_cliente);
        $stmt->execute();
        $cliente = $stmt->get_result()->fetch_assoc();

        $frete = calcular_frete($cliente['cep'] ?? '');

        if ($frete === null)
            {
                throw new ErroCompra("Não foi possível calcular o frete para o seu CEP.");
            }

        $valor_frete = $frete['valor'];
        $valor_total = $preco_total + $valor_frete;
            
        $stmt = $conn->prepare("INSERT INTO pedidos (id_cliente, valor_frete, valor_total) VALUES (?, ?, ?)");
        $stmt->bind_param("idd", $id_cliente, $valor_frete, $valor_total);
        $stmt->execute();

        $id_pedido = $conn->insert_id;

        $stmt_item = $conn->prepare("INSERT INTO itens_pedido (id_pedido, id_produto, quantidade, preco_unitario) VALUES (?, ?, ?, ?)");
        $stmt_estoque = $conn->prepare("UPDATE produtos SET estoque_produto = estoque_produto - ? WHERE id = ?");

        foreach ($itens as $i)
            {
                $stmt_item->bind_param("iiid", $id_pedido, $i['id'], $i['quantidade'], $i['preco']);
                $stmt_item->execute();

                $stmt_estoque->bind_param("ii", $i['quantidade'], $i['id']);
                $stmt_estoque->execute();
            }


        $conn->commit();

        if ($origem === 'carrinho')
            {
                unset($_SESSION['carrinho']);
            }

        header('Location: pedido_concluido.php?id=' . $id_pedido);
        exit;
    }
    catch (ErroCompra $e)
    {
        $conn->rollback();
        $msg = json_encode($e->getMessage());
        echo "<script>alert($msg); window.location = '$voltar';</script>";
    }
    catch (Exception $e) 
    {
        $conn->rollback();
        echo "<script>alert('Não foi possível finalizar o pedido. Tente novamente.'); window.location = '$voltar';</script>";
    }

    
?>