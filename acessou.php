<?php
session_start();
if(!isset($_SESSION['email_cliente']) || !isset($_SESSION['senha_cliente']))
{
    unset($_SESSION['email_cliente']);
    unset($_SESSION['senha_cliente']);
    header('Location: login.html');
    exit;
}
print_r($_SESSION);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acessou o Sistema!</title>
    <link href="index.CSS" rel="stylesheet">
</head>
<body>
    <h1>Bem-vindo ao Sistema!</h1>
    <p>Você acessou o sistema com sucesso.</p>
</body>
</html>