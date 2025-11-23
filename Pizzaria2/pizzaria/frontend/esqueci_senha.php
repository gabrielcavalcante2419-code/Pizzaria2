<?php
include('includes/header_deslogado.php');
?>

<div class="form-container-lg">
    <div class="form-box-lg">
        <h2>Esqueci Minha Senha</h2>
        <form action="../frontend/pergunta_esqueci_senha.php" method="POST">
            <div class="input-group-lg">
                <input type="email" name="email" placeholder="Digite Seu Email" required><br><br>
                <button class="btn-add-form" type="submit">Enviar</button>
            </div>
        </form>
        <div id="mensagem" class="mensagem">
            <?php if (isset($_GET['erro']) && $_GET['erro'] == 1): ?>
            <p style="color: red; font-weight: bold;">Resposta incorreta! Tente novamente.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include ('../frontend/includes/footer.php'); ?>