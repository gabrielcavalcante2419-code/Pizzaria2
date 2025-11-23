<?php
session_start();
include("../backend/conexao.php");

// Verifica se o usuário é admin_master para acessar esta página
if (!isset($_SESSION['usuario_cargo']) || $_SESSION['usuario_cargo'] !== 'admin_master') {
    header("Location: index.php");
    exit;
}

// Verifica se recebeu id no GET
if (!isset($_GET['id'])) {
    echo "ID de usuário não fornecido.";
    exit;
}

$id = intval($_GET['id']);

// Busca usuário no banco usando mysqli (ajuste para mysqli, já que você usa bind_param)
$stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
if (!$stmt) {
    die("Erro na preparação da consulta: " . $conn->error);
}
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();
$stmt->close();

if (!$usuario) {
    echo "Usuário não encontrado.";
    exit;
}

// Função para formatar data para exibição
function formatarDataExibicao($data) {
    if (!empty($data) && $data != '0000-00-00') {
        return date("d/m/Y", strtotime($data));
    }
    return '';
}

include('includes/header_logado.php');
?>

<body>
    <section class="menu-section-form-editar_perfil">
        <div class="add-pizza-container">
            <div class="add-pizza-form">
                <div class="linha-decorativa-form">
                    <span class="linha-texto-form">
                        <h1>EDITAR USUÁRIO</h1>
                    </span>
                </div>
                <form id="formEditarUsuarioAdm" method="POST" enctype="multipart/form-data" action="../backend/salvar_perfil_adm_usuario.php?id=<?= $id ?>">

                    <!-- Foto de perfil -->
                    <div class="foto-perfil-container">
                        <img id="preview-foto" src="<?= htmlspecialchars(!empty($usuario['foto']) ? "../imagens_usuarios/{$usuario['foto']}" : "../imagens_usuarios/foto_padrao.jpg") ?>" alt="Foto do Usuário" class="foto-preview" style="max-width: 120px; border-radius: 50%;">

                        <div class="botoes-foto">
                            <label class="btn">
                                Adicionar Foto
                                <input type="file" name="foto_perfil" accept="image/*" style="display: none;" onchange="previewImagem(this)">
                            </label>

                            <button type="button" class="btn btn-remover" onclick="removerImagem()">Remover Foto</button>
                        </div>

                        <input type="hidden" name="remover_foto" id="remover_foto" value="0">
                    </div>

                    <input type="text" name="nome" placeholder="Nome Completo" value="<?= htmlspecialchars($usuario['nome']) ?>" required>

                    <input type="text" name="login" placeholder="Login" value="<?= htmlspecialchars($usuario['login']) ?>" required>

                    <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($usuario['email']) ?>" required>

                    <input type="text" name="nome_mae" placeholder="Nome da Mãe" value="<?= htmlspecialchars($usuario['nome_mae']) ?>">

                    <input type="text" name="data_nascimento" placeholder="Data de Nascimento (dd/mm/aaaa)" value="<?= htmlspecialchars(formatarDataExibicao($usuario['data_nascimento'])) ?>">

                    <input type="text" name="cpf" placeholder="CPF" value="<?= htmlspecialchars($usuario['cpf']) ?>">

                    <input type="text" name="telefone" placeholder="Telefone" value="<?= htmlspecialchars($usuario['telefone']) ?>">

                    <input type="text" name="endereco" placeholder="Endereço" value="<?= htmlspecialchars($usuario['endereco']) ?>">

                    <input type="text" name="bairro" placeholder="Bairro" value="<?= htmlspecialchars($usuario['bairro']) ?>">

                    <input type="text" name="cidade" placeholder="Cidade" value="<?= htmlspecialchars($usuario['cidade']) ?>">

                    <input type="text" name="uf" placeholder="Estado (UF)" maxlength="2" value="<?= htmlspecialchars($usuario['uf']) ?>">

                    <input type="text" name="complemento" placeholder="Complemento" value="<?= htmlspecialchars($usuario['complemento']) ?>">

                    <input type="text" name="cep" placeholder="CEP" value="<?= htmlspecialchars($usuario['cep']) ?>">

                    <div class="senha-container">
                        <input type="password" name="senha" id="senha" placeholder="Deixe em branco para não alterar" />
                        <button type="button" class="toggle-senha-pf-a" data-target="senha" aria-label="Mostrar senha">👁️</button>
                    </div>

                    <div class="senha-container">
                        <input type="password" name="confirmar_senha" id="confirmar_senha" placeholder="Confirmar Nova Senha">
                        <button type="button" class="toggle-senha-pf-a" data-target="confirmar_senha" aria-label="Mostrar senha">👁️</button>
                    </div>

                    <label for="cargo">Cargo / Perfil:</label>
                    <select name="cargo" id="cargo" required>
                        <option value="admin_master" <?= $usuario['cargo'] === 'admin_master' ? 'selected' : '' ?>>Admin Master</option>
                        <option value="gerente" <?= $usuario['cargo'] === 'gerente' ? 'selected' : '' ?>>Gerente</option>
                        <option value="funcionario" <?= $usuario['cargo'] === 'funcionario' ? 'selected' : '' ?>>Funcionário</option>
                        <option value="usuario" <?= $usuario['cargo'] === 'usuario' ? 'selected' : '' ?>>Usuário</option>
                    </select>

                    <button type="submit" class="btn">Salvar Alterações</button>
                    <a href="../frontend/adm.php" class="back-btn">Cancelar</a>
                </form>

                <div id="mensagem" style="display:none; margin: 10px 0;"></div>
            </div>
        </div>
    </section>

    <script src="../frontend/js/editar_perfil_adm.js"></script>

<?php include '../frontend/includes/footer.php'; ?>
