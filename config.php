<?php
    $dbhost = "localhost";
    $dbuser = "root";   
    $dbpassword = "";
    $dbname = "site_compras";

    $conn = new mysqli($dbhost, $dbuser, $dbpassword, $dbname);

    /*if ($conn->connect_errno) {
        echo "Falha na conexão: " . $conn->connect_error;
    }   
    else
    {
        echo "Conexão bem sucedida!";
    }*/

?>