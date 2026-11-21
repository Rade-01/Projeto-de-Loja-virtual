<?php
if(isset($_POST['submit']))
    {
        /*print_r($_POST['nome_cliente']);
        print_r($_POST['email_cliente']);
        print_r($_POST['senha_cliente']);
        print_r($_POST['cep_cliente']);
        print_r($_POST['estado_cliente']);
        print_r($_POST['cidade_cliente']);
        print_r($_POST['bairro_cliente']);
        print_r($_POST['rua_cliente']);
        print_r($_POST['casa_cliente']);*/

        $nome = $_POST['nome_cliente'];
        $email = $_POST['email_cliente'];
        $senha = password_hash($_POST['senha_cliente'], PASSWORD_DEFAULT);
        $cep = $_POST['cep_cliente'];
        $estado = $_POST['estado_cliente'];
        $cidade = $_POST['cidade_cliente'];
        $bairro = $_POST['bairro_cliente'];
        $rua = $_POST['rua_cliente'];
        $casa = $_POST['casa_cliente'];

        include_once('config.php');

        $result = mysqli_query($conn, "INSERT INTO cliente(nome, email, senha, cep, estado, cidade, bairro, rua, casa) 
        VALUES ('$nome', '$email', '$senha', '$cep', '$estado', '$cidade', '$bairro', '$rua', '$casa')");
    }
?>



<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criação de conta</title>
</head>
<body>
    <form action="index.php" method="POST">
        <input type="text" name="nome_cliente" placeholder="Digite o seu nome!" required>
        <br>
        <input type= "email" name="email_cliente" placeholder="exemplo@email.com" required>
        <br>
        <input type="password" name="senha_cliente" placeholder="Crie uma senha!" required>

        <br>

        <input type="number" name="cep_cliente" placeholder="CEP ex: 12345678" id="CEP" required>
        <button onclick="bora()">Verificar CEP</button>

        <br>

        <input type="text" name="estado_cliente" placeholder="Digite seu Estado!" id="Estado" required>
        <br>
        <input type="text" name="cidade_cliente" placeholder="Digite sua Cidade!" id="Cidade" required>
        <br>
        <input type="text" name="bairro_cliente" placeholder="Digite seu Bairro!" id="Bairro" required>
        <br>
        <input type="text" name="rua_cliente" placeholder="Digite sua Rua!" id="Logradouro" required> 
        <input type="number" name="casa_cliente" placeholder="Digite o número da sua casa!" required>
        <br>
        <button type="submit" name="submit">Criar!</button>
    <form>

    <script src="index.JS"></script>
</body>
</html>