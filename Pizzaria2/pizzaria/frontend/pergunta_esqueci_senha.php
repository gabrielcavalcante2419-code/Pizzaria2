<?php
session_start();
include("../backend/conexao.php");

$email = trim($_POST['email'] ?? '');

// Busca o usuário pelo email
$stmt = $conn->prepare("SELECT id, nome_mae, cep, data_nascimento FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows == 0) {
    echo "<script>alert('E-mail não encontrado.'); window.location.href='../frontend/esqueci_senha.php';</script>";
    exit;
}

$stmt->bind_result($id, $nome_mae, $cep, $data_nascimento);
$stmt->fetch();
$stmt->close();
$conn->close();

// Perguntas possíveis
$perguntas = ['nome_mae', 'cep', 'data_nascimento'];
$pergunta = $perguntas[array_rand($perguntas)];

// Guardar na sessão
$_SESSION['recuperar_usuario_id'] = $id;
$_SESSION['recuperar_pergunta'] = $pergunta;

// Texto para exibir no form
$texto_pergunta = [
    'nome_mae' => 'Qual é o nome da sua mãe?',
    'cep' => 'Qual é o seu CEP?',
    'data_nascimento' => 'Qual é sua data de nascimento?'
];

include('includes/header_deslogado.php');
?>

<div class="form-container-2FA">
    <div class="form-box-2FA">
        <h2>Confirmação de Segurança</h2>
        <form action="../backend/verificar_resposta_esqueci.php" method="POST">
            <div class="input-group-lg">
                <input type="text" name="resposta" required placeholder="<?= htmlspecialchars($texto_pergunta[$pergunta]); ?>"><br><br>
                <button class="btn-add-form" type="submit">Confirmar</button>
            </div>
        </form>
    </div>
</div>

<?php include '../frontend/includes/footer.php'; ?>
