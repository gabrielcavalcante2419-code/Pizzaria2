<?php
ob_start();
session_start();
header('Content-Type: application/json');
include("../backend/conexao.php");

$response = ['status' => 'erro', 'mensagem' => 'Erro inesperado.'];

// Verifica permissão
if (!isset($_SESSION['usuario_cargo']) || $_SESSION['usuario_cargo'] !== 'admin_master') {
    $response['mensagem'] = 'Acesso negado.';
    echo json_encode($response);
    exit;
}

// Verifica ID válido
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $response['mensagem'] = 'ID de usuário inválido.';
    echo json_encode($response);
    exit;
}

$id = intval($_GET['id']);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST['nome'] ?? '');
    $login = trim($_POST['login'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $nome_mae = trim($_POST['nome_mae'] ?? '');
    $data_nascimento_raw = $_POST["data_nascimento"] ?? '';
    $cpf = trim($_POST['cpf'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $endereco = trim($_POST['endereco'] ?? '');
    $bairro = trim($_POST['bairro'] ?? '');
    $cidade = trim($_POST['cidade'] ?? '');
    $uf = trim($_POST['uf'] ?? '');
    $complemento = trim($_POST['complemento'] ?? '');
    $cep = trim($_POST['cep'] ?? '');
    $cargo = $_POST['cargo'] ?? 'usuario';

    if ($nome === '' || $login === '' || $email === '') {
        $response['mensagem'] = 'Preencha nome, login e email.';
        echo json_encode($response);
        exit;
    }

    $opcoes_cargo = ['admin_master', 'gerente', 'funcionario', 'usuario'];
    if (!in_array($cargo, $opcoes_cargo)) {
        $cargo = 'usuario';
    }

    // Converte data nascimento
    $data_nascimento = null;
    if (!empty($data_nascimento_raw)) {
        $formatos = ["Y-m-d", "d-m-Y", "d/m/Y", "d.m.Y", "d m Y"];
        foreach ($formatos as $formato) {
            $data_obj = DateTime::createFromFormat($formato, $data_nascimento_raw);
            if ($data_obj !== false) {
                $data_nascimento = $data_obj->format('Y-m-d');
                break;
            }
        }
        if ($data_nascimento === null) {
            $response['mensagem'] = 'Data de nascimento inválida.';
            echo json_encode($response);
            exit;
        }
    }

    // Atualiza dados principais
    $stmt = $conn->prepare("UPDATE usuarios SET nome=?, data_nascimento=?, cpf=?, nome_mae=?, email=?, telefone=?, endereco=?, bairro=?, cidade=?, uf=?, complemento=?, login=?, cep=?, cargo=? WHERE id=?");
    if (!$stmt) {
        $response['mensagem'] = "Erro na preparação da query: " . $conn->error;
        echo json_encode($response);
        exit;
    }

    $stmt->bind_param("ssssssssssssssi", $nome, $data_nascimento, $cpf, $nome_mae, $email, $telefone, $endereco, $bairro, $cidade, $uf, $complemento, $login, $cep, $cargo, $id);
    if (!$stmt->execute()) {
        $response['mensagem'] = "Erro ao atualizar usuário: " . $stmt->error;
        echo json_encode($response);
        exit;
    }
    $stmt->close();

    // Atualiza senha, se fornecida
    if (!empty($_POST['senha']) && $_POST['senha'] === $_POST['confirmar_senha']) {
        $senha_hash = password_hash($_POST['senha'], PASSWORD_DEFAULT);
        $stmtSenha = $conn->prepare("UPDATE usuarios SET senha = ? WHERE id = ?");
        if (!$stmtSenha) {
            $response['mensagem'] = "Erro na preparação da query da senha: " . $conn->error;
            echo json_encode($response);
            exit;
        }
        $stmtSenha->bind_param("si", $senha_hash, $id);
        if (!$stmtSenha->execute()) {
            $response['mensagem'] = "Erro ao atualizar senha: " . $stmtSenha->error;
            echo json_encode($response);
            exit;
        }
        $stmtSenha->close();
    } else if (!empty($_POST['senha']) && $_POST['senha'] !== $_POST['confirmar_senha']) {
        $response['mensagem'] = "As senhas não coincidem.";
        echo json_encode($response);
        exit;
    }

    // FOTO DE PERFIL
    $uploadDir = "../imagens_usuarios/";
    $fotoAntiga = null;
    $novaFoto = null;

    // Busca a foto atual
    $stmtFoto = $conn->prepare("SELECT foto FROM usuarios WHERE id = ?");
    $stmtFoto->bind_param("i", $id);
    $stmtFoto->execute();
    $stmtFoto->bind_result($fotoAntiga);
    $stmtFoto->fetch();
    $stmtFoto->close();

    $removerFoto = ($_POST['remover_foto'] ?? '0') === '1';

    if ($removerFoto) {
        if ($fotoAntiga && file_exists($uploadDir . $fotoAntiga)) {
            unlink($uploadDir . $fotoAntiga);
        }
        $stmtRemover = $conn->prepare("UPDATE usuarios SET foto = NULL WHERE id = ?");
        $stmtRemover->bind_param("i", $id);
        $stmtRemover->execute();
        $stmtRemover->close();

        // Atualiza sessão se for o próprio usuário
        if (isset($_SESSION['usuario_id']) && $_SESSION['usuario_id'] == $id) {
            $_SESSION['usuario_foto'] = '';
        }

    } elseif (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] === UPLOAD_ERR_OK) {
        $arquivoTmp = $_FILES['foto_perfil']['tmp_name'];
        $nomeOriginal = $_FILES['foto_perfil']['name'];
        $extensao = strtolower(pathinfo($nomeOriginal, PATHINFO_EXTENSION));
        $extensoesPermitidas = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($extensao, $extensoesPermitidas)) {
            $response['mensagem'] = 'Formato de imagem inválido.';
            echo json_encode($response);
            exit;
        }

        $novoNome = "foto_adm_{$id}_" . time() . "." . $extensao;
        $destino = $uploadDir . $novoNome;

        if (!move_uploaded_file($arquivoTmp, $destino)) {
            $response['mensagem'] = 'Erro ao salvar imagem.';
            echo json_encode($response);
            exit;
        }

        // Remove a antiga, se existir
        if ($fotoAntiga && file_exists($uploadDir . $fotoAntiga)) {
            unlink($uploadDir . $fotoAntiga);
        }

        $stmtAtualiza = $conn->prepare("UPDATE usuarios SET foto = ? WHERE id = ?");
        $stmtAtualiza->bind_param("si", $novoNome, $id);
        $stmtAtualiza->execute();
        $stmtAtualiza->close();

        $novaFoto = $novoNome;

        // Atualiza sessão se for o próprio usuário
        if (isset($_SESSION['usuario_id']) && $_SESSION['usuario_id'] == $id) {
            $_SESSION['usuario_foto'] = $novaFoto;
        }
    }

    $response['status'] = 'sucesso';
    $response['mensagem'] = 'Usuário atualizado com sucesso.';
    echo json_encode($response);
    exit;
}

$response['mensagem'] = 'Método inválido.';
echo json_encode($response);
ob_end_flush();
