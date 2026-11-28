<?php

function buscar_itens($conn, $lista)
{
    $itens = [];

    $stmt = $conn->prepare("SELECT id, nome_produto, estoque_produto, preco_produto FROM produtos WHERE id = ?");

    foreach ($lista as $id_produto => $quantidade)
        {
            $stmt->bind_param("i", $id_produto);
            $stmt->execute();
            $p = $stmt->get_result()->fetch_assoc();

            if ($p)
                {
                    $p['quantidade'] = $quantidade;
                    $p['subtotal'] = $p['preco_produto'] * $quantidade;
                    $itens[] = $p;
                }
        }
    return $itens;
}

?>