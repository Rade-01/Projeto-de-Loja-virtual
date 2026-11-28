<?php
session_start();

if (isset($_POST['submit']) && !empty($_POST['email_cliente']) && !empty($_POST['senha_cliente']))
{
    include_once('config.php');

    $email = $_POST['email_cliente'];
    $senha = $_POST['senha_cliente'];

    $stmt = $conn->prepare("SELECT id, nome, senha, admin FROM cliente WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $usuario = $stmt->get_result()->fetch_assoc();

    if ($usuario && password_verify($senha, $usuario['senha'])) {
        session_regenerate_id(true);
        $_SESSION['id_cliente'] = $usuario['id'];
        $_SESSION['nome_cliente'] = $usuario['nome'];
        $_SESSION['admin'] = (int) $usuario['admin'];

        header('Location: home.php');
        exit;
    }


    header('Location: login.html?erro=1');
    exit;
}

header('Location: login.html');
exit;