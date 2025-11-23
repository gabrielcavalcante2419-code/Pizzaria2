<?php
header("Content-Type: application/json");
include("conexao.php");

$cpf = $_POST['cpf'] ?? '';

if (empty($cpf)) {
    echo json_encode(["sucesso" => false, "erro" => "CPF não informado"]);
    exit;
}

// Remover pontos e traço
$cpf_limpo = preg_replace("/[^0-9]/", "", $cpf);

// Verificar se existe no banco
$stmt = $conn->prepare("SELECT id FROM usuarios WHERE cpf = ?");
$stmt->bind_param("s", $cpf_limpo);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode(["sucesso" => true]);
} else {
    echo json_encode(["sucesso" => false]);
}
?>
