<?php
session_start();
include("../backend/conexao.php");

if (isset($_SESSION['usuario_id'])) {
    $usuario_id = $_SESSION['usuario_id'];

    // Insere log de saída
    $stmt = $conn->prepare("
        INSERT INTO logs (usuario_id, acao)
        VALUES (?, 'Saída')
    ");
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    $stmt->close();
}

// Agora destrói a sessão
session_destroy();

// Redireciona para a página pública (ajuste o caminho se for preciso)
header("Location: ../frontend/index.php");
exit();
?>
