<?php
include "db.php";
function selecionarTabela ($tabela) {
global $conexao; 
    $sql = "SELECT * FROM $tabela";
    $resultado = mysqli_query($conexao,$sql);
    return $resultado;

}
function criarUsuario ($usuario){
    global $conexao;
    $sql = "INSERT INTO `usuarios` (`nome`) VALUES ('$usuario')";
    $resultado = mysqli_query($conexao,$sql);
    return $resultado;
}
?>