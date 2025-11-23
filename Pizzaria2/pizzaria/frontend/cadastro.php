<?php
include('includes/header_deslogado.php');
?>

<div class="form-container-rg">
    <div class="form-box-rg">
        <h2>Cadastro</h2>

        <!-- 🟢 ID para o form -->
        <form id="formCadastro" action="../backend/processa_cadastro.php" method="POST" enctype="multipart/form-data">

            <!-- 🟣 Imagem de Perfil no topo -->
            <div class="input-group-rg image-preview-container">
                <label for="foto_perfil" style="color: gold; font-weight: bold;">Foto de Perfil:</label>

                <div class="preview-wrapper">
                    <img id="previewImagem" src="../imagens_usuarios/padrao.png" alt="Prévia da Foto" class="preview-img">
                </div>

                <!-- Botões -->
                <div class="preview-buttons">
                    <label for="foto_perfil" class="btn-preview">Adicionar Foto</label>
                    <button type="button" class="btn-preview btn-remover" id="btnRemoverFoto">Remover Foto</button>
                </div>

                <!-- Input oculto -->
                <input type="file" name="foto_perfil" id="foto_perfil" accept="image/*" hidden>
            </div>

            <!-- Nome Completo -->
            <div class="input-group-rg">
                <input type="text" name="nome" placeholder="Nome Completo" required>
            </div>

            <!-- Login -->
            <div class="input-group-rg">
                <input type="text" name="login" placeholder="Login" required>
            </div>

            <!-- Email -->
            <div class="input-group-rg">
                <input type="email" name="email" placeholder="E-mail" required>
            </div>

            <!-- Data de Nascimento -->
            <div class="input-group-rg">
                <input type="text" name="data_nascimento" placeholder="Data de Nascimento (ex: 01/01/2000)" required>
            </div>

            <!-- CPF -->
            <div class="input-group-rg">
                <input type="text" name="cpf" placeholder="CPF (ex: 123.456.789-00)" required>
            </div>

            <!-- CEP -->
            <div class="input-group-rg">
                <input type="text" name="cep" placeholder="CEP (ex: 12345-678)">
            </div>

            <!-- Endereço -->
            <div class="input-group-rg">
                <input type="text" name="endereco" placeholder="Endereço" required>
            </div>

            <!-- Bairro (novo campo) -->
            <div class="input-group-rg">
                <input type="text" name="bairro" placeholder="Bairro">
            </div>

            <!-- Cidade (novo campo) -->
            <div class="input-group-rg">
                <input type="text" name="cidade" placeholder="Cidade">
            </div>

            <!-- Estado (novo campo) -->
            <div class="input-group-rg">
                <input type="text" name="uf" placeholder="Estado (UF)" maxlength="2">
            </div>

            <!-- Complemento -->
            <div class="input-group-rg">
                <input type="text" name="complemento" placeholder="Complemento">
            </div>

            <!-- Nome da Mãe -->
            <div class="input-group-rg">
                <input type="text" name="nome_mae" placeholder="Nome da Mãe" required>
            </div>

            <!-- Telefone -->
            <div class="input-group-rg">
                <input type="text" name="telefone" placeholder="Telefone Celular (ex: (21) 91234-5678)" required>
            </div>

            <!-- Senha -->
            <div class="input-group-rg senha-wrapper-rg">
                <input type="password" id="senha" name="senha" placeholder="Senha" title="A senha deve conter exatamente 8 letras ou números" required>
                <button type="button" class="toggle-senha-rg" data-target="senha" aria-label="Mostrar/Ocultar senha">👁️</button>
            </div>

            <!-- Confirmar Senha -->
            <div class="input-group-rg senha-wrapper-rg">
                <input type="password" id="confirmar_senha" name="confirmar_senha" placeholder="Confirmação da Senha" title="A senha deve conter exatamente 8 letras ou números" required>
                <button type="button" class="toggle-senha-rg" data-target="confirmar_senha" aria-label="Mostrar/Ocultar confirmação da senha">👁️</button>
            </div>

            <!-- Botões -->
            <div class="btn-container-rg">
                <button class="btn-rg" type="submit">Enviar</button>
                <button class="btn-rg" type="reset">Limpar Tela</button>
            </div>
            <p>Já tem uma conta? <a href="login.php">Entre</a></p>

            <div id="mensagem" class="mensagem"></div>

        </form>
    </div>
</div>

<script src="../frontend/js/cadastro.js"></script>
<?php include '../frontend/includes/footer.php'; ?>
