<?php
session_start();
include("../backend/conexao.php");

if (!isset($_SESSION['recuperar_usuario_id'], $_SESSION['recuperar_pergunta'])) {
    header("Location: ../frontend/esqueci_senha.php");
    exit;
}

$id = $_SESSION['recuperar_usuario_id'];
$campo = $_SESSION['recuperar_pergunta'];
$resposta = trim($_POST['resposta'] ?? '');

$campos_permitidos = ['nome_mae', 'cep', 'data_nascimento'];
if (!in_array($campo, $campos_permitidos)) {
    die("Campo inválido.");
}

// Busca resposta correta
$stmt = $conn->prepare("SELECT $campo FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($resposta_correta);
$stmt->fetch();
$stmt->close();
$conn->close();

// Normalização para comparar respostas
function normalizar_data($entrada) {
    $formatos = ["d-m-Y", "d/m/Y", "d.m.Y", "d m Y", "dmy", "dmY"];
    foreach ($formatos as $formato) {
        $data = DateTime::createFromFormat($formato, $entrada);
        if ($data) return $data->format("Y-m-d");
    }
    $timestamp = strtotime($entrada);
    if ($timestamp) return date("Y-m-d", $timestamp);
    return null;
}

function normalizar_cep($cep) {
    $numeros = preg_replace("/\D/", "", $cep);
    return strlen($numeros) === 8 ? substr($numeros, 0, 5) . '-' . substr($numeros, 5, 3) : null;
}

if ($campo == "data_nascimento") {
    $resposta_user = normalizar_data($resposta);
} elseif ($campo == "cep") {
    $resposta_user = normalizar_cep($resposta);
    $resposta_correta = normalizar_cep($resposta_correta);
} else {
    $resposta_user = strtolower(trim($resposta));
    $resposta_correta = strtolower(trim($resposta_correta));
}

if ($resposta_user === $resposta_correta) {
    $_SESSION['permitido_redefinir'] = true;
    $_SESSION['usuario_id_esqueci'] = $id; // importante para redefinir senha
    header("Location: ../frontend/redefinir_senha.php");
    exit;
} else {
    header("Location: ../frontend/esqueci_senha.php?erro=1");
    exit;
}
