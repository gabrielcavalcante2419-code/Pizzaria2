<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include("conexao.php");
include("helpers/log_helper.php");
session_start();

// após excluir:
registrar_log($_SESSION['usuario_id'], "Excluiu o usuário ID $id");

// Verifica se é admin master
if (!isset($_SESSION['admin_master']) || $_SESSION['admin_master'] != 1) {
    header("Location: ../frontend/index.php");
    exit;
}

// Verifica se o ID foi fornecido
if (!isset($_GET['id'])) {
    echo "ID de usuário não fornecido.";
    exit;
}

$id = intval($_GET['id']);

// Impede que o admin delete a si mesmo
if (isset($_SESSION['id']) && $_SESSION['id'] == $id) {
    echo "Você não pode excluir a si mesmo.";
    exit;
}

// Prepara e executa a exclusão com segurança
$stmt = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: ../frontend/adm.php?msg=excluido");
    exit;
} else {
    echo "Erro ao excluir o usuário: " . $stmt->error;
}

$stmt->close();
$conn->close();