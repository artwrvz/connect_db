<?php
echo "Sistema de Banco de Dados";
$hostname = "localhost";
$username = "root";
$password = "";
$dbname = "exemplo";
$conexao = mysqli_connect(
$hostname,
$username,
$password,
$dbname);
if(!$conexao){
    die("Erro na conexão como banco de dados");
}
