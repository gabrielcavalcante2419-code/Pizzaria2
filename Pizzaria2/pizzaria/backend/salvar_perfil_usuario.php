<?php
include("../backend/conexao.php");
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Usuário não está logado.']);
    exit;
}

$id = $_SESSION['usuario_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["nome"] ?? '';
    $data_nascimento_raw = $_POST["data_nascimento"] ?? '';

    $formatos = ["Y-m-d", "d-m-Y", "d/m/Y", "d.m.Y", "d m Y"];
    $data_nascimento = null;

    if (!empty($data_nascimento_raw)) {
        foreach ($formatos as $formato) {
            $data_obj = DateTime::createFromFormat($formato, $data_nascimento_raw);
            if ($data_obj) {
                $data_nascimento = $data_obj->format('Y-m-d');
                break;
            }
        }
    }

    $cpf = $_POST["cpf"] ?? '';
    $nome_mae = $_POST["nome_mae"] ?? '';
    $email = $_POST["email"] ?? '';
    $telefone = $_POST["telefone"] ?? '';
    $endereco = $_POST["endereco"] ?? '';
    $bairro = $_POST["bairro"] ?? '';
    $cidade = $_POST["cidade"] ?? '';
    $uf = $_POST["uf"] ?? '';
    $complemento = $_POST["complemento"] ?? '';
    $login = $_POST["login"] ?? '';
    $cep = $_POST["cep"] ?? '';

    $atualizarSenha = false;
    $senha_hash = null;

    if (!empty($_POST["senha"]) || !empty($_POST["confirmar_senha"])) {
        $senha = $_POST["senha"];
        $confirmar_senha = $_POST["confirmar_senha"];

        if ($senha !== $confirmar_senha) {
            echo json_encode(['status' => 'erro', 'mensagem' => 'As senhas não coincidem.']);
            exit;
        }

        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
        $atualizarSenha = true;
    }

    // Upload foto
    $uploadDir = "../imagens_usuarios/";
    $fotoNome = null;

    // Busca foto antiga para apagar se necessário
    $stmtFotoAntiga = $conn->prepare("SELECT foto FROM usuarios WHERE id = ?");
    $stmtFotoAntiga->bind_param("i", $id);
    $stmtFotoAntiga->execute();
    $resultFotoAntiga = $stmtFotoAntiga->get_result();
    $fotoAntiga = null;
    if ($resultFotoAntiga->num_rows > 0) {
        $row = $resultFotoAntiga->fetch_assoc();
        $fotoAntiga = $row['foto'];
    }
    $stmtFotoAntiga->close();

    // Verifica se usuário quer remover a foto
    $removerFoto = ($_POST['remover_foto'] ?? '0') === '1';

    if ($removerFoto) {
        if ($fotoAntiga && file_exists($uploadDir . $fotoAntiga)) {
            unlink($uploadDir . $fotoAntiga);
        }
        $fotoNome = null; // vai zerar no banco
        $_SESSION['usuario_foto'] = "../backend/uploads/foto_padrao.jpg"; // aqui seta a imagem padrão
    }
     elseif (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] === UPLOAD_ERR_OK) {
        $arquivoTmp = $_FILES['foto_perfil']['tmp_name'];
        $arquivoNomeOriginal = $_FILES['foto_perfil']['name'];
        $arquivoTamanho = $_FILES['foto_perfil']['size'];

        $extensoesValidas = ['jpg', 'jpeg', 'png', 'gif'];
        $extensao = strtolower(pathinfo($arquivoNomeOriginal, PATHINFO_EXTENSION));

        if (!in_array($extensao, $extensoesValidas)) {
            echo json_encode(['status' => 'erro', 'mensagem' => 'Formato da imagem inválido.']);
            exit;
        }

        if ($arquivoTamanho > 5 * 1024 * 1024) {
            echo json_encode(['status' => 'erro', 'mensagem' => 'Imagem muito grande. Máximo 5MB.']);
            exit;
        }

        // Gera nome único para evitar conflito
        $fotoNome = "perfil_{$id}_" . time() . "." . $extensao;
        $destino = $uploadDir . $fotoNome;

        if (!move_uploaded_file($arquivoTmp, $destino)) {
            echo json_encode(['status' => 'erro', 'mensagem' => 'Falha ao salvar a imagem.']);
            exit;
        }

        // Apaga a foto antiga
        if ($fotoAntiga && file_exists($uploadDir . $fotoAntiga)) {
            unlink($uploadDir . $fotoAntiga);
        }

        $_SESSION['usuario_foto'] = $fotoNome; // atualiza sessão com nova foto
    } else {
        // Nenhuma alteração na foto (mantém a antiga)
        $fotoNome = $fotoAntiga;
        $_SESSION['usuario_foto'] = $fotoAntiga; // mantém sessão atualizada
    }

    // Atualizar dados
    if ($atualizarSenha) {
        $stmt = $conn->prepare("UPDATE usuarios SET 
            nome = ?, data_nascimento = ?, cpf = ?, nome_mae = ?, 
            email = ?, telefone = ?, endereco = ?, bairro = ?, cidade = ?, uf = ?, complemento = ?, login = ?, senha = ?, cep = ?, foto = ?
            WHERE id = ?");
        $stmt->bind_param("sssssssssssssssi", 
            $nome, $data_nascimento, $cpf, $nome_mae, 
            $email, $telefone, $endereco, $bairro, $cidade, $uf, $complemento, $login, $senha_hash, $cep, $fotoNome, $id);
    } else {
        $stmt = $conn->prepare("UPDATE usuarios SET 
            nome = ?, data_nascimento = ?, cpf = ?, nome_mae = ?, 
            email = ?, telefone = ?, endereco = ?, bairro = ?, cidade = ?, uf = ?, complemento = ?, login = ?, cep = ?, foto = ?
            WHERE id = ?");
        $stmt->bind_param("ssssssssssssssi", 
            $nome, $data_nascimento, $cpf, $nome_mae, 
            $email, $telefone, $endereco, $bairro, $cidade, $uf, $complemento, $login, $cep, $fotoNome, $id);
    }

    if ($stmt->execute()) {
        $_SESSION['usuario_nome'] = $nome;
        $_SESSION['usuario_login'] = $login;
        echo json_encode(['status' => 'sucesso', 'mensagem' => 'Perfil atualizado com sucesso.']);
    } else {
        echo json_encode(['status' => 'erro', 'mensagem' => 'Erro ao atualizar perfil: ' . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
}
