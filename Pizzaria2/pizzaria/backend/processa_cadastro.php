<?php
ob_clean();
header('Content-Type: text/plain; charset=utf-8');
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("conexao.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome            = trim($_POST["nome"] ?? "");
    $data_nasc_br    = trim($_POST["data_nascimento"] ?? "");
    $nome_mae        = trim($_POST["nome_mae"] ?? "");
    $cpf             = preg_replace('/\D/', '', $_POST["cpf"] ?? "");
    $email           = trim($_POST["email"] ?? "");
    $telefone        = preg_replace('/\D/', '', $_POST["telefone"] ?? "");
    $cep             = preg_replace('/\D/', '', $_POST["cep"] ?? "");
    $endereco        = trim($_POST["endereco"] ?? "");
    $bairro          = trim($_POST["bairro"] ?? "");
    $cidade          = trim($_POST["cidade"] ?? "");
    $uf              = trim($_POST["uf"] ?? "");
    $complemento     = trim($_POST["complemento"] ?? "");
    $login           = trim($_POST["login"] ?? "");
    $senha           = $_POST["senha"] ?? "";
    $confirmar_senha = $_POST["confirmar_senha"] ?? "";

    // Validações
    if (empty($nome) || empty($email) || empty($cpf) || empty($senha) || empty($login)) {
        echo "Erro: Campos obrigatórios não preenchidos.";
        exit;
    }

    if ($senha !== $confirmar_senha) {
        echo "Erro: As senhas não coincidem.";
        exit;
    }

    if (!preg_match('/^[a-zA-Z0-9]{8}$/', $senha)) {
        echo "Erro: A senha deve conter exatamente 8 caracteres alfanuméricos (letras e números, sem símbolos).";
        exit;
    }

    if (strlen($cep) !== 8) {
        echo "Erro: CEP inválido.";
        exit;
    }

    $data = DateTime::createFromFormat('d/m/Y', $data_nasc_br);
    if (!$data) {
        echo "Erro: Data de nascimento inválida.";
        exit;
    }
    $data_formatada = $data->format('Y-m-d');

    // Verifica se já existe email ou CPF
    $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ? OR cpf = ?");
    $stmt->bind_param("ss", $email, $cpf);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        echo "Erro: Já existe um cadastro com este e-mail ou CPF.";
        $stmt->close();
        exit;
    }
    $stmt->close();

    // 🔄 Processar imagem de perfil (se enviada)
    $caminho_foto = null;
    if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] === UPLOAD_ERR_OK) {
        $fotoTmp = $_FILES['foto_perfil']['tmp_name'];
        $fotoNome = basename($_FILES['foto_perfil']['name']);
        $ext = strtolower(pathinfo($fotoNome, PATHINFO_EXTENSION));

        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
            $nomeFinal = uniqid("perfil_") . "." . $ext;
            $pasta = "../imagens_usuarios/";
            if (!is_dir($pasta)) {
                mkdir($pasta, 0755, true);
            }
            $caminhoCompleto = $pasta . $nomeFinal;

            if (move_uploaded_file($fotoTmp, $caminhoCompleto)) {
                $caminho_foto = $caminhoCompleto;
            } else {
                echo "Erro ao salvar a imagem.";
                exit;
            }
        } else {
            echo "Formato de imagem inválido.";
            exit;
        }
    }

    // Hash da senha
    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

    // Inserir usuário no banco
    $stmt = $conn->prepare("
        INSERT INTO usuarios 
        (nome, data_nascimento, nome_mae, cpf, email, telefone, cep, endereco, bairro, cidade, uf, complemento, login, senha, foto)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param(
        "sssssssssssssss",
        $nome,
        $data_formatada,
        $nome_mae,
        $cpf,
        $email,
        $telefone,
        $cep,
        $endereco,
        $bairro,
        $cidade,
        $uf,
        $complemento,
        $login,
        $senha_hash,
        $caminho_foto
    );

    if ($stmt->execute()) {
        echo "Cadastro realizado com sucesso!";
    } else {
        echo "Erro ao cadastrar: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
