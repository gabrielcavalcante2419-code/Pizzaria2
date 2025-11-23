<?php
$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "pizzaria"; // aqui você escolhe o banco principal que vai usar

$conn = new mysqli($host, $usuario, $senha, $banco);

// Verifica conexão
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
?>
