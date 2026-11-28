<?php
$conexao = mysqli_connect("localhost", "root", "", "stylist");

if (!$conexao) {
    die("Erro na conexão: " . mysqli_connect_error());
}

echo "Conectou!";
