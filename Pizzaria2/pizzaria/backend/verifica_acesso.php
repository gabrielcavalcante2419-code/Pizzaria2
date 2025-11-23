<?php
// Inicia a sessão apenas se ainda não estiver ativa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$acesso_requerido = $acesso_requerido ?? "publico";

// Se for necessário estar logado
if ($acesso_requerido === "logado") {
    if (!isset($_SESSION['usuario_id'])) {
        header("Location: ../frontend/login.php");
        exit;
    }
}

// Se for necessário ser admin
if ($acesso_requerido === "admin") {
    if (!isset($_SESSION['usuario_id']) || !isset($_SESSION['cargo']) || !in_array($_SESSION['cargo'], ['admin_master', 'admin'])) {
        header("Location: ../frontend/login.php");
        exit;
    }
}
?>
