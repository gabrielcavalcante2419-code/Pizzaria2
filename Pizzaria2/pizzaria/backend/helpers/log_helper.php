<?php
include_once("../backend/conexao.php");

function registrar_log($usuario_id, $acao) {
    global $conn;

    $ip = $_SERVER['REMOTE_ADDR'];
    $stmt = $conn->prepare("INSERT INTO logs (usuario_id, acao, ip) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $usuario_id, $acao, $ip);
    $stmt->execute();
    $stmt->close();
}
?>
