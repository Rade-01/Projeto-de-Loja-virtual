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
        $cep = preg_replace('/\D/', '', $_POST['cep_cliente']);
        $estado = $_POST['estado_cliente'];
        $cidade = $_POST['cidade_cliente'];
        $bairro = $_POST['bairro_cliente'];
        $rua = $_POST['rua_cliente'];
        $casa = $_POST['casa_cliente'];

        if (strlen($cep) !== 8)
            {
                echo "<script>alert('CEP inválido! O CEP deve ter 8 dígitos.'); window.history.back();</script>";
                exit;
            }
                    
        include_once('config.php');
        
        $stmt = mysqli_prepare($conn, "INSERT INTO cliente(nome, email, senha, cep, estado, cidade, bairro, rua, casa)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

        try {
            mysqli_stmt_bind_param($stmt, "ssssssssi", $nome, $email, $senha, $cep, $estado, $cidade, $bairro, $rua, $casa);
            mysqli_stmt_execute($stmt);
            echo "<script>alert('Conta criada com sucesso!');</script>";

        } catch (Exception $e) {
            if ($e->getCode() === 1062) {
                echo "<script>alert('Erro: O email já está em uso. Por favor, escolha outro email.');</script>";
            } else {
                echo "<script>alert('Erro ao criar a conta');</script>";
            }
        }
        mysqli_stmt_close($stmt);

    }
?>



<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criação de conta</title>
    <link rel="stylesheet" href="index.CSS">
</head>
<body>
    <form action="cadastro.php" method="POST">
        <div class="formulario">
            <fieldset>
                <legend>Criação de conta</legend>
                <div class="inputbox">
                <input type="text" name="nome_cliente" required class="inputUser">
                <label for="nome_cliente" class="labelUser">Nome</label>
                </div>

                <br>
                <br>

                <div class="inputbox">
                <input type= "text" name="email_cliente" required class="inputUser">
                <label for="email_cliente" class="labelUser">Email</label>
                </div>

                <br>
                <br>

                <div class="inputbox">
                <input type="password" name="senha_cliente" required class="inputUser">
                <label for="senha_cliente" class="labelUser">Senha</label>
                </div>

                <br>
                <br>

                <div class="inputbox">
                <input type="number" name="cep_cliente" id="CEP" required class="inputUser">
                <label for="cep_cliente" class="labelUser">CEP</label>
                </div>

                <br>
                <button type="button" onclick="bora()">Verificar CEP</button>        
                                                               
                <br>
                <br>
                <br>

                <div class="inputbox">
                <input type="text" name="estado_cliente" id="Estado" required class="inputUser">
                <label for="estado_cliente" class="labelUser">Estado</label>
                </div>

                <br>
                <br>

                <div class="inputbox">
                <input type="text" name="cidade_cliente" id="Cidade" required class="inputUser">
                <label for="cidade_cliente" class="labelUser">Cidade</label>
                </div>

                <br>
                <br>

                <div class="inputbox">
                <input type="text" name="bairro_cliente" id="Bairro" required class="inputUser">
                <label for="bairro_cliente" class="labelUser">Bairro</label>
                </div>

                <br>
                <br>

                <div class="inputbox">
                <input type="text" name="rua_cliente" id="Logradouro" required class="inputUser">
                <label for="rua_cliente" class="labelUser">Rua</label>
                </div>

                <br>
                <br>

                <div class="inputbox">
                <input type="number" name="casa_cliente" required class="inputUser">
                <label for="casa_cliente" class="labelUser">Número da Casa</label>
                </div>
                
                <br>
                <br>

                <button type="submit" name="submit">Criar!</button>
                
                <br>
                <br>

                <button type="button" onclick="window.location.href='login.html'">Já tenho conta</button>
            </fieldset>
        </div>
    </form>
    
    <script src="index.JS"></script>
</body>
</html>