<?php
session_start();
include_once(__DIR__ . "/../conexao.php");

$logFile = __DIR__ . "/log_debug.txt";

// Apenas para testar: registrar o que está chegando
file_put_contents($logFile, "Iniciado\n", FILE_APPEND);

if (!isset($_SESSION['usuario_id'])) {
    file_put_contents($logFile, "Sessão não encontrada\n", FILE_APPEND);
    http_response_code(403);
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$ip = $_SERVER['REMOTE_ADDR'];
$acao = "Fechou a aba ou saiu da página";

$stmt = $conn->prepare("INSERT INTO logs (usuario_id, acao, ip) VALUES (?, ?, ?)");
$stmt->bind_param("iss", $usuario_id, $acao, $ip);
$stmt->execute();
$stmt->close();

file_put_contents($logFile, "Log inserido com sucesso\n", FILE_APPEND);
http_response_code(200);
