<?php
session_start();

    if(isset($_POST['submit']) && !empty($_POST['email_cliente']) && !empty($_POST['senha_cliente']))
    {
        include_once('config.php');

        $email = $_POST['email_cliente'];
        $senha = $_POST['senha_cliente'];
        
        $result = mysqli_query($conn, "SELECT senha FROM cliente WHERE email = '$email'");
        $usuario = mysqli_fetch_assoc($result);
        if($usuario !== null) {
            $senha_hash = $usuario['senha'];
        } else {
            unset($_SESSION['email_cliente']);
            unset($_SESSION['senha_cliente']);
            header('Location: login.html');
            exit;
        }

        if (password_verify($senha, $senha_hash)) {
            $_SESSION['email_cliente'] = $email; // Armazena o email do usuário na sessão
            $_SESSION['senha_cliente'] = $senha; // Armazena a senhana sessão (não recomendado armazenar senhas em texto simples)
            header('Location: acessou.php');    
            exit;
        } else {
            unset($_SESSION['email_cliente']);
            unset($_SESSION['senha_cliente']);
            header('Location: login.html');
            exit;
        }
    }
    else
    {
    header('Location: login.html');
    exit;
    }
?>

