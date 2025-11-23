<?php
session_start();
include("../backend/conexao.php");

// Verifica se é um admin ou gerente
$permitidos = ['admin_master', 'gerente'];
if (!isset($_SESSION['usuario_cargo']) || !in_array($_SESSION['usuario_cargo'], $permitidos)) {
    http_response_code(403);
    echo "Acesso negado.";
    exit;
}

if (isset($_POST['id']) && isset($_POST['novo_cargo'])) {
    $id = $_POST['id'];
    $novoCargo = $_POST['novo_cargo'];

    $stmt = $conn->prepare("UPDATE usuarios SET cargo = ? WHERE id = ?");
    $stmt->bind_param("si", $novoCargo, $id);

    if ($stmt->execute()) {
        echo "Cargo atualizado com sucesso.";
    } else {
        echo "Erro ao atualizar o cargo.";
    }
} else {
    echo "Dados inválidos.";
}

// Redireciona de volta para a página anterior
header("Location: " . $_SERVER['HTTP_REFERER']);
exit;
?>

