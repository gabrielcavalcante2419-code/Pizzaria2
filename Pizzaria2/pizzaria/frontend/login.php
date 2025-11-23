<?php
include('includes/header_deslogado.php');
?>
    
    <div class="form-container-lg">
        <div class="form-box-lg">
            <h2>Login</h2>
            <!-- 🟢 ID para o form -->
            <form id="formLogin" method="POST">
                <div class="input-group-lg">
                    <label><input type="text" placeholder="E-mail ou nome de usuário" id="usuario" name="usuario" required></label>
                </div>
                <div class="input-group-lg">
                    <label for="password">
                        <div class="senha-wrapper">
                            <input type="password" id="password" name="senha" placeholder="Digite sua senha" required>
                            <button type="button" class="toggle-senha-lg" data-target="password">👁️</button>
                        </div>
                    </label>
                </div>
                
                <!-- Botões -->
                <div class="btn-container-lg">
                    <button class="btn-lg" type="submit">Enviar</button>
                    <button class="btn-lg" type="reset">Limpar</button>
                </div>
                <p>Crie sua conta? <a href="cadastro.php">Cadastre-se</a></p>

                <!-- ✅ Link de esqueci a senha -->
                <p><a href="esqueci_senha.php">Esqueci minha senha</a></p>

            </form>

            <!-- 🟡 Div para exibir erros -->
            <div id="mensagem" style="margin-top: 15px; font-weight: bold;" data-sucesso="<?php echo $_GET['sucesso'] ?? ''; ?>"></div>
        </div>
    </div>
    
    <script src="../frontend/js/login.js" defer></script>

<?php include '../frontend/includes/footer.php'; ?>
