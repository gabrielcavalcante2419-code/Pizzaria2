<?php
include 'verifica_acesso.php';
include 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $tipo = filter_input(INPUT_POST, 'tipo', FILTER_SANITIZE_STRING);
    $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING);
    $descricao = filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_STRING);

    if (!$id || !$tipo || !in_array($tipo, ['pizza', 'bebida'])) {
        die("Parâmetros inválidos.");
    }

    $imagem = $_FILES['imagem'];
    $novo_caminho = '';

    $tabela = $tipo === 'pizza' ? 'sabores' : 'bebidas';

    // Buscar imagem atual
    $get = $conn->prepare("SELECT imagem FROM $tabela WHERE id = ?");
    $get->bind_param("i", $id);
    $get->execute();
    $res = $get->get_result()->fetch_assoc();

    if (!$res) {
        die("Item não encontrado.");
    }

    $imagem_atual = $res['imagem'];
    $novo_caminho = $imagem_atual;

    // Upload da nova imagem
    if ($imagem['error'] === UPLOAD_ERR_OK) {
        // Apaga imagem antiga
        if (!empty($imagem_atual) && file_exists($imagem_atual)) {
            unlink($imagem_atual);
        }

        // Gerar nome de arquivo mais legível
        $ext = pathinfo($imagem['name'], PATHINFO_EXTENSION);
        $nome_base = preg_replace('/[^a-zA-Z0-9]/', '_', strtolower($nome));
        $nomeImagem = $nome_base . '_' . uniqid() . '.' . $ext;

        $novo_caminho = '../frontend/uploads/' . $nomeImagem;
        move_uploaded_file($imagem['tmp_name'], $novo_caminho);
    }

    if ($tipo === 'pizza') {
        $preco_p = filter_input(INPUT_POST, 'preco_p', FILTER_VALIDATE_FLOAT);
        $preco_m = filter_input(INPUT_POST, 'preco_m', FILTER_VALIDATE_FLOAT);
        $preco_g = filter_input(INPUT_POST, 'preco_g', FILTER_VALIDATE_FLOAT);

        $stmt = $conn->prepare("UPDATE sabores SET nome=?, preco_p=?, preco_m=?, preco_g=?, descricao=?, imagem=? WHERE id=?");
        $stmt->bind_param("sdddssi", $nome, $preco_p, $preco_m, $preco_g, $descricao, $novo_caminho, $id);
    } else {
        $preco = filter_input(INPUT_POST, 'preco', FILTER_VALIDATE_FLOAT);

        $stmt = $conn->prepare("UPDATE bebidas SET nome=?, preco=?, descricao=?, imagem=? WHERE id=?");
        $stmt->bind_param("sdssi", $nome, $preco, $descricao, $novo_caminho, $id);
    }

    if ($stmt->execute()) {
        header("Location: ../frontend/pizza_adm.php?id=" . urlencode($id) . "&tipo=" . urlencode($tipo) . "&status=ok");
        exit;
    } else {
        echo "Erro ao salvar alterações: " . $conn->error;
    }

    $stmt->close();
    $get->close();
}

$conn->close();
?>
