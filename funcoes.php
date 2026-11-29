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

function calcular_frete($cep)
{
    $cep = preg_replace('/\D/', '', (string) $cep);

    if (strlen($cep) !== 8)
        {
            return null;
        }

    $prefixo = (int) substr($cep, 0, 3);

    $faixas = [
        [660, 669, 8.00,  'Belém'],
        [670, 688, 18.00, 'Pará'],
        [400, 699, 30.00, 'Norte e Nordeste'],
        [700, 799, 35.00, 'Centro-Oeste'],
        [0,   399, 40.00, 'Sudeste'],
        [800, 999, 45.00, 'Sul'],
    ];

    foreach ($faixas as $f)
        {
            if ($prefixo >= $f[0] && $prefixo <= $f[1])
                {
                    return ['valor' => $f[2], 'regiao' => $f[3]];
                }
        }

    return null;
}
?>