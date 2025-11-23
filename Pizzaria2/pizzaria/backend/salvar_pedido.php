<?php
// salvar_pedido.php
header('Content-Type: application/json');
include_once('conexao.php'); // Ajuste o caminho se precisar

// Receber o JSON bruto da requisição POST
$rawData = file_get_contents('php://input');
$data = json_decode($rawData, true);

if (!$data) {
    echo json_encode(['sucesso' => false, 'erro' => 'JSON inválido ou não enviado']);
    exit;
}

// Dados recebidos
$cpf = $data['cpf'] ?? '';
$total = $data['total'] ?? 0;
$metodo = $data['metodo'] ?? '';
$itens = $data['itens'] ?? [];

if (empty($cpf) || $total <= 0 || empty($metodo) || empty($itens)) {
    echo json_encode(['sucesso' => false, 'erro' => 'Dados incompletos']);
    exit;
}

// Validação simples do CPF (só números)
$cpf_limpo = preg_replace('/\D/', '', $cpf);
if (strlen($cpf_limpo) !== 11) {
    echo json_encode(['sucesso' => false, 'erro' => 'CPF inválido']);
    exit;
}

// Opcional: consultar usuário pelo CPF no banco para garantir que existe
$stmt = $conn->prepare("SELECT id FROM usuarios WHERE cpf = ?");
$stmt->bind_param("s", $cpf_limpo);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['sucesso' => false, 'erro' => 'CPF não cadastrado no sistema']);
    exit;
}

$usuario = $result->fetch_assoc();
$usuario_id = $usuario['id'];

// Iniciar transação
$conn->begin_transaction();

try {
    // 1. Inserir pedido na tabela pedidos
    $stmt = $conn->prepare("INSERT INTO pedidos (usuario_id, total, metodo_pagamento, data_pedido, status) VALUES (?, ?, ?, NOW(), 'Pedido Recebido')");
    $stmt->bind_param("ids", $usuario_id, $total, $metodo);
    $stmt->execute();
    
    $pedido_id = $stmt->insert_id;
    
    if (!$pedido_id) {
        throw new Exception("Erro ao inserir pedido");
    }

    // 2. Inserir itens na tabela itens_pedido (supondo que exista)
    $stmtItem = $conn->prepare("INSERT INTO itens_pedido (pedido_id, nome_item, preco_unitario, quantidade, subtotal) VALUES (?, ?, ?, ?, ?)");
    
    foreach ($itens as $nome => $item) {
        $quantidade = intval($item['quantity']);
        $preco_unitario = floatval($item['price']);
        $subtotal_item = $quantidade * $preco_unitario;
        
        $stmtItem->bind_param("isidd", $pedido_id, $nome, $preco_unitario, $quantidade, $subtotal_item);
        $stmtItem->execute();
    }

    // Commit
    $conn->commit();

    echo json_encode(['sucesso' => true, 'pedido_id' => $pedido_id]);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['sucesso' => false, 'erro' => $e->getMessage()]);
}

$conn->close();
