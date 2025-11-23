<?php
session_start();
include("../backend/conexao.php");

// Redireciona se não estiver logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['usuario_id'];

// Busca dados do usuário
$stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$usuario) {
    echo "Usuário não encontrado.";
    exit;
}

function formatarDataExibicao($data) {
    if (!empty($data) && $data != '0000-00-00') {
        return date("d/m/Y", strtotime($data));
    }
    return '';
}

// Define o caminho da foto (padrão se vazio)
$fotoPerfil = "../imagens_usuarios/padrao.png";
if (!empty($usuario['foto']) && file_exists("../imagens_usuarios/" . $usuario['foto'])) {
    $fotoPerfil = "../imagens_usuarios/" . $usuario['foto'];
}

include('includes/header_logado.php');
?>

<body>
    <section class="menu-section-form-editar_perfil">
        <div class="add-pizza-container">
            <div class="add-pizza-form">
                <div class="linha-decorativa-form">
                    <span class="linha-texto-form">
                        <h1>EDITAR PERFIL</h1>
                    </span>
                </div>

                <form id="formEditarPerfil" method="POST" enctype="multipart/form-data">

                    <!-- Imagem de Perfil -->
                    <div class="input-group-rg image-preview-container">
                        <label for="foto_perfil" style="color: gold; font-weight: bold;">Foto de Perfil:</label>

                        <div class="preview-wrapper">
                            <img id="previewImagem" src="<?= $fotoPerfil ?>" alt="Prévia da Foto" class="preview-img">
                        </div>

                        <!-- Botões -->
                        <div class="preview-buttons">
                            <label for="foto_perfil" class="btn-preview">Adicionar Foto</label>
                            <button type="button" class="btn-preview btn-remover" id="btnRemoverFoto">Remover Foto</button>
                        </div>

                        <!-- Input oculto -->
                        <input type="file" name="foto_perfil" id="foto_perfil" accept="image/*" hidden>

                        <!-- Input hidden para sinalizar remoção -->
                        <input type="hidden" name="remover_foto" id="remover_foto" value="0">
                    </div>

                    <input type="text" name="nome" placeholder="Nome Completo" value="<?= htmlspecialchars($usuario['nome']) ?>" required>
                    <input type="text" name="login" placeholder="Login" value="<?= htmlspecialchars($usuario['login']) ?>" required>
                    <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($usuario['email']) ?>" required>
                    <input type="text" name="nome_mae" placeholder="Nome da Mãe" value="<?= htmlspecialchars($usuario['nome_mae']) ?>">
                    <input type="text" name="data_nascimento" placeholder="Data de Nascimento" value="<?= htmlspecialchars(formatarDataExibicao($usuario['data_nascimento'])) ?>">
                    <input type="text" name="cpf" placeholder="CPF" value="<?= htmlspecialchars($usuario['cpf']) ?>">
                    <input type="text" name="telefone" placeholder="Telefone" value="<?= htmlspecialchars($usuario['telefone']) ?>">
                    <input type="text" name="endereco" placeholder="Endereço" value="<?= htmlspecialchars($usuario['endereco']) ?>">
                    <input type="text" name="bairro" placeholder="Bairro" value="<?= htmlspecialchars($usuario['bairro']) ?>">
                    <input type="text" name="cidade" placeholder="Cidade" value="<?= htmlspecialchars($usuario['cidade']) ?>">
                    <input type="text" name="uf" placeholder="Estado (UF)" maxlength="2" value="<?= htmlspecialchars($usuario['uf']) ?>">
                    <input type="text" name="complemento" placeholder="Complemento" value="<?= htmlspecialchars($usuario['complemento']) ?>">
                    <input type="text" name="cep" placeholder="CEP" value="<?= htmlspecialchars($usuario['cep']) ?>">

                    <div class="senha-container">
                        <input type="password" name="senha" id="senha" placeholder="Nova senha (deixe em branco para manter)">
                        <button type="button" class="toggle-senha-pf-a" data-target="senha">👁️</button>
                    </div>

                    <div class="senha-container">
                        <input type="password" name="confirmar_senha" id="confirmar_senha" placeholder="Confirmar Nova Senha">
                        <button type="button" class="toggle-senha-pf-a" data-target="confirmar_senha">👁️</button>
                    </div>

                    <button type="submit" class="btn">Salvar Alterações</button>
                    <a href="index.php" class="back-btn">Cancelar</a>
                </form>

                <div id="mensagem" style="margin-top: 1rem; font-weight: bold;"></div>

            </div>
        </div>
    </section>

    <script src="../frontend/js/editar_perfil.js"></script>

<?php include '../frontend/includes/footer.php'; ?>
