<?php
session_start();

if (!isset($_SESSION['permitido_redefinir'])) {
    header("Location: ../frontend/esqueci_senha.php");
    exit;
}

include('includes/header_deslogado.php');
?>

<body>
    <div class="form-container-lg">
        <div class="form-box-lg">
            <h2>Redefinir Senha</h2>
            <form id="formRedefinir" action="../backend/processar_redefinicao.php" method="POST">
                <div class="input-group-lg">
                    <input type="password" name="nova_senha" id="nova_senha" placeholder="Nova Senha" title="A senha deve conter exatamente 8 letras ou números" required><br>
                    <input type="password" name="confirmar_senha" id="confirmar_senha" placeholder="Confirmar Senha" title="A senha deve conter exatamente 8 letras ou números" required><br>
                    <button class="btn-add-form" type="submit">Salvar</button>
                </div>
            </form>

            <div id="mensagem" class="mensagem"
                data-erro="<?php echo $_GET['erro'] ?? ''; ?>"
                data-sucesso="<?php echo $_GET['sucesso'] ?? ''; ?>">
            </div>
        </div>
    </div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const msgDiv = document.getElementById("mensagem");
    const erro = msgDiv.dataset.erro;
    const sucesso = msgDiv.dataset.sucesso;

    if (erro) {
        let mensagem = "";
        switch (erro) {
            case "senhas":
                mensagem = "As senhas não coincidem!";
                break;
            case "campos_vazios":
                mensagem = "Por favor, preencha todos os campos!";
                break;
            case "execucao":
                mensagem = "Erro ao atualizar a senha. Tente novamente.";
                break;
            case "prepare":
                mensagem = "Erro interno. Contate o suporte.";
                break;
            case "formato_senha":
                mensagem = "A senha deve conter exatamente 8 letras ou números.";
                break;
        }
        if (mensagem) {
            msgDiv.innerHTML = `<p style="color: red; font-weight: bold;">${mensagem}</p>`;
        }
    }

    if (sucesso === "senha_redefinida") {
        msgDiv.innerHTML = `<p style="color: green; font-weight: bold;">Senha redefinida com sucesso! Redirecionando para o login...</p>`;
        setTimeout(() => {
            window.location.href = "../frontend/login.php";
        }, 3000);
    }
});
</script>

<?php include '../frontend/includes/footer.php'; ?>
