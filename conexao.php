<?php
$host = "127.0.0.1";
$usuario = "root";
$senha = "";
$banco = "nexustech";

$conexao = mysqli_connect($host, $usuario, $senha, $banco);

if(!$conexao) {
    die("Erro na conexão");
}

?>