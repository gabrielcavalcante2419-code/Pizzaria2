<?php
include("conexao.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST["usuario"] ?? '');
    $senha = $_POST["senha"] ?? '';

    if (empty($usuario) || empty($senha)) {
        echo "Erro: Usuário e senha são obrigatórios.";
        exit;
    }

    // Define a consulta para login via e-mail ou login
    if (filter_var($usuario, FILTER_VALIDATE_EMAIL)) {
        $sql = "SELECT id, nome, login, senha, cargo, foto FROM usuarios WHERE email = ?";
    } else {
        $sql = "SELECT id, nome, login, senha, cargo, foto FROM usuarios WHERE login = ?";
    }

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo "Erro no banco de dados.";
        exit;
    }

    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 0) {
        echo "Erro: E-mail ou login não cadastrado.";
        exit;
    }

    $stmt->bind_result($id, $nome, $login, $hash, $cargo, $foto);
    $stmt->fetch();

    if (password_verify($senha, $hash)) {
        // Dados para sessão
        $_SESSION['usuario_id'] = $id;
        $_SESSION['usuario_nome'] = $nome;
        $_SESSION['usuario_login'] = $login;
        $_SESSION['usuario_cargo'] = $cargo;
        $_SESSION['usuario_foto'] = $foto ?: 'foto_padrao.jpg';

        // Sorteia pergunta 2FA
        $perguntas = ["nome_mae", "cep", "data_nascimento"];
        $pergunta_sorteada = $perguntas[array_rand($perguntas)];
        $_SESSION['pergunta_2fa'] = $pergunta_sorteada;

        // Registra log
        $ip = $_SERVER['REMOTE_ADDR'];
        $acao = "Login 2FA - Pergunta exibida: " . $pergunta_sorteada;

        $stmtLog = $conn->prepare("INSERT INTO logs (usuario_id, acao, data_hora, ip) VALUES (?, ?, NOW(), ?)");
        $stmtLog->bind_param("iss", $id, $acao, $ip);
        $stmtLog->execute();
        $stmtLog->close();

        echo "2fa"; // Indica para o frontend que vai iniciar a segunda etapa
    } else {
        echo "Erro: Senha incorreta.";
    }

    $stmt->close();
    $conn->close();
}
?>
