<?php
session_start();
include("../backend/conexao.php");

// Verificações de segurança de sessão
if (!isset($_SESSION['permitido_redefinir']) || !isset($_SESSION['usuario_id_esqueci'])) {
    header("Location: ../frontend/esqueci_senha.php");
    exit;
}

// Recebe e valida os dados
$nova_senha = $_POST['nova_senha'] ?? '';
$confirmar_senha = $_POST['confirmar_senha'] ?? '';

if (empty($nova_senha) || empty($confirmar_senha)) {
    header("Location: ../frontend/redefinir_senha.php?erro=campos_vazios");
    exit;
}

if ($nova_senha !== $confirmar_senha) {
    header("Location: ../frontend/redefinir_senha.php?erro=senhas");
    exit;
}

// Verifica se a senha tem exatamente 8 caracteres alfanuméricos
if (!preg_match('/^[a-zA-Z0-9]{8}$/', $nova_senha)) {
    header("Location: ../frontend/redefinir_senha.php?erro=formato_senha");
    exit;
}

// Atualiza a senha no banco
$id = $_SESSION['usuario_id_esqueci'];
$senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE usuarios SET senha = ? WHERE id = ?");
if (!$stmt) {
    header("Location: ../frontend/redefinir_senha.php?erro=prepare");
    exit;
}

$stmt->bind_param("si", $senha_hash, $id);

if (!$stmt->execute()) {
    header("Location: ../frontend/redefinir_senha.php?erro=execucao");
    exit;
}

$stmt->close();
$conn->close();

// Limpa a sessão de redefinição
unset($_SESSION['permitido_redefinir']);
unset($_SESSION['usuario_id_esqueci']);

// Redireciona para o login com a mensagem de sucesso
header("Location: ../frontend/login.php?sucesso=senha_redefinida");
exit;
