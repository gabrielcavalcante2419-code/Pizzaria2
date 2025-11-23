<?php
include("conexao.php");
session_start();

header("Content-Type: text/plain"); // garante que o retorno será texto puro

if (!isset($_SESSION['usuario_id']) || !isset($_SESSION['pergunta_2fa'])) {
    echo "Sessão inválida.";
    exit;
}

$id = $_SESSION['usuario_id'];
$campo = $_SESSION['pergunta_2fa'];
$resposta = trim($_POST['resposta']);

// Buscar a resposta correta no banco
$stmt = $conn->prepare("SELECT $campo FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($resposta_correta);
$stmt->fetch();
$stmt->close();
$conn->close();

// Normalizar
function normalizar_data($entrada) {
    $entrada = trim($entrada);
    $formatos = ["d-m-Y", "d/m/Y", "d.m.Y", "d m Y", "dmy", "dmY"];
    foreach ($formatos as $formato) {
        $data = DateTime::createFromFormat($formato, $entrada);
        if ($data) {
            return $data->format("Y-m-d");
        }
    }
    $timestamp = strtotime($entrada);
    if ($timestamp) {
        return date("Y-m-d", $timestamp);
    }
    return null;
}

function normalizar_cep($cep) {
    $numeros = preg_replace("/\D/", "", $cep);
    if (strlen($numeros) === 8) {
        return substr($numeros, 0, 5) . '-' . substr($numeros, 5, 3);
    }
    return null;
}

if ($campo === "data_nascimento") {
    $resposta_user = normalizar_data($resposta);
} elseif ($campo === "cep") {
    $resposta_user = normalizar_cep($resposta);
    $resposta_correta = normalizar_cep($resposta_correta);
} else {
    $resposta_user = strtolower(trim($resposta));
    $resposta_correta = strtolower(trim($resposta_correta));
}

if ($resposta_user === $resposta_correta) {
    unset($_SESSION['pergunta_2fa']);
    echo "sucesso";
} else {
    echo "Resposta incorreta. Tente novamente.";
}
?>
