<?php
session_start();

if (!isset($_SESSION['usuario_id']) || !isset($_SESSION['pergunta_2fa'])) {
    header("Location: login.php");
    exit;
}

$pergunta = $_SESSION['pergunta_2fa'];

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
        <!-- 🟢 ID para o form -->
        <form id="form2fa" action="../backend/verificar_resposta_2fa.php" method="POST">
            <div class="input-group-lg">
                <input type="text" name="resposta" placeholder="<?= $texto_pergunta[$pergunta] ?>" required><br>
            </div>

            <button class="btn-2FA" type="submit">Confirmar</button>

        </form>
        
        <!-- 🟡 Div para exibir erros -->
        <div id="mensagem" style="margin-top: 15px; font-weight: bold;"></div>

    </div>
</div>
</body>

<script src="../frontend/js/2FA.js"></script>

<?php include '../frontend/includes/footer.php'; ?>