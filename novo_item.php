<?php
session_start();

if (!isset($_SESSION['id_cliente']))
    {
        header('Location: login.html');
        exit;
    }

if (empty($_SESSION['admin'])) 
    {
        header('Location: home.php');
        exit;
    }

include_once('config.php');

if(isset($_POST['submit']))
    {   
        $imagem = $_FILES['imagem_produto'];
        $nome = $_POST['nome_produto'];
        $descricao = $_POST['descricao_produto'];
        $estoque = $_POST['estoque_produto'];
        $preco = $_POST['preco_produto'];

        if($imagem['error'] !== UPLOAD_ERR_OK)
            {
                echo("<script>alert('Erro, tente novamente mais tarde!'); window.location = 'novo_item.php';</script>");
                exit;
            }

        if ($imagem['size'] > 2*1024*1024)
            {
                echo("<script>alert('Imagem muito grande!'); window.location = 'novo_item.php';</script>");
                exit;
            }

        $verificando = ['image/jpeg' => 'jpeg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $tipo = mime_content_type($imagem['tmp_name']);

        if (!isset($verificando[$tipo]))
            {
                echo("<script>alert('Tipo não suportado!'); window.location = 'novo_item.php';</script>");
                exit;
            }

        $nomearquivo = uniqid('prod_', true) . '.' . $verificando[$tipo];

        if (!move_uploaded_file($imagem['tmp_name'], __DIR__ . '/uploads/' . $nomearquivo))
            {
                echo("<script>alert('Não foi possivel salvar a imagem!'); window.location = 'novo_item.php';</script>");
                exit;
            }


        $stmt = mysqli_prepare($conn, "INSERT INTO produtos(imagem_produto, nome_produto, descricao_produto, estoque_produto, preco_produto)
        VALUES (?, ?, ?, ?, ?)");

        try {
            mysqli_stmt_bind_param($stmt, "sssid", $nomearquivo, $nome, $descricao, $estoque, $preco);
            mysqli_stmt_execute($stmt);
            echo "<script>alert('Produto cadastrado com sucesso!');</script>";

        } catch (Exception $e) {
            echo "<script>alert('Erro ao cadastrar o produto');</script>";
        }

        mysqli_stmt_close($stmt);
    }
?>



<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionando produto!</title>
    <link rel="stylesheet" href="index.CSS">
</head>
<body>
    <form action="novo_item.php" method="POST" enctype="multipart/form-data"> 
    <div class="formulario">
        <fieldset>
            <legend>Digite os dados do produto</legend>
            <div class="inputbox">
                <input type="file" name="imagem_produto" accept="image/*" required class="inputUser">
            </div>
            
            <br>
            <br>

            <div class="inputbox">
                <input type="text" name="nome_produto" id="nome_produto" required class="inputUser">
                <label for="nome_produto" class="labelUser">Nome do produto</label>
            </div>
            
            <br>
            <br>

            <div class="inputbox">
                <textarea name="descricao_produto" required class="descricao" placeholder="Descrição do produto"></textarea>
            </div>

            <br>
            <br>

            <div class="inputbox">
                <input type="number" name="estoque_produto" id="estoque_produto" required class="inputUser">
                <label for="estoque_produto" class="labelUser">Quantidade no estoque</label>
            </div>

            <br>
            <br>

            <div class="inputbox">
                <input type="number" step="0.01" name="preco_produto" id="preco_produto" required class="inputUser">
                <label for="preco_produto" class="labelUser">Preço do produto</label>
            </div>

            <br>
            <br>

            <button type="submit" name="submit">Cadastrar produto</button>

            <br>
            <br>

            <button type="button" onclick="window.location.href='home.php'">Voltar</button>

        </fieldset>
    </div>
    </form>
</body>
</html>