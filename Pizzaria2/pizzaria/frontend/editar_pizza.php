<?php
$acesso_requerido = "admin_master";
include(__DIR__ . "/../backend/verifica_acesso.php");

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$tipo = filter_input(INPUT_GET, 'tipo', FILTER_SANITIZE_STRING);

if ($id === false || empty($tipo)) {
    die("Parâmetros inválidos.");
}

include(__DIR__ . "/../backend/get_item.php");
$item = getItem($tipo, $id);

include('includes/header_logado.php');
?>

<body>
<section class="menu-section-form">
    <div class="add-pizza-container">
        <form method="post" action="../backend/salvar_edicao.php" enctype="multipart/form-data">
            <div class="add-pizza-form">
                <div class="linha-decorativa-form">
                    <span class="linha-texto-form"><h1>EDITAR PRODUTO: <?= htmlspecialchars($item['nome']) ?></h1></span>
                </div>

                <div class="input-group-cads centralizado">

                    <div class="foto-e-acoes">
                        <!-- Botão de upload -->
                        <div class="lado-esquerdo">
                            <label class="custom-file-input" for="imagemInput">Escolher nova foto</label>
                            <input type="file" name="imagem" id="imagemInput"><br>
                            <span id="nomeArquivo">Nenhum arquivo selecionado</span>
                        </div>

                        <!-- Foto atual -->
                        <div class="foto-preview-container">
                            <?php if (!empty($item['imagem'])): ?>
                                <img id="previewImagem" src="<?= htmlspecialchars($item['imagem']) ?>" alt="Prévia da Imagem" class="user-photo-preview" style="display:block;">
                            <?php else: ?>
                                <img id="previewImagem" src="#" alt="Prévia da Imagem" class="user-photo-preview" style="display:none;">
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <?php if (isset($_GET['status']) && $_GET['status'] === 'ok'): ?>
                    <p class="success-msg" style="color: green; font-weight: bold;">Produto atualizado com sucesso!</p>
                <?php elseif (isset($_GET['status']) && $_GET['status'] === 'erro'): ?>
                    <p class="error-msg" style="color: red; font-weight: bold;">Erro ao atualizar o produto.</p>
                <?php endif; ?>

                <h2>Editar <?= ucfirst(htmlspecialchars($tipo)) ?>:</h2>

                <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
                <input type="hidden" name="tipo" value="<?= htmlspecialchars($tipo) ?>">

                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($item['nome']) ?>" required>

                <label for="descricao">Descrição:</label>
                <textarea id="descricao" name="descricao" required><?= htmlspecialchars($item['descricao']) ?></textarea>

                <?php if ($tipo === 'pizza'): ?>
                    <label for="preco_p">Preço P:</label>
                    <input type="number" step="0.01" id="preco_p" name="preco_p" value="<?= htmlspecialchars($item['preco_p']) ?>">

                    <label for="preco_m">Preço M:</label>
                    <input type="number" step="0.01" id="preco_m" name="preco_m" value="<?= htmlspecialchars($item['preco_m']) ?>">

                    <label for="preco_g">Preço G:</label>
                    <input type="number" step="0.01" id="preco_g" name="preco_g" value="<?= htmlspecialchars($item['preco_g']) ?>">
                <?php else: ?>
                    <label for="preco">Preço:</label>
                    <input type="number" step="0.01" id="preco" name="preco" value="<?= htmlspecialchars($item['preco']) ?>">
                <?php endif; ?>

                <button class="btn-add-form" type="submit">Salvar Alterações</button>
            </div>
        </form>
    </div>
</section>

<script>
  const inputImagem = document.getElementById('imagemInput');
  const nomeArquivoSpan = document.getElementById('nomeArquivo');
  const previewImagem = document.getElementById('previewImagem');

  if (inputImagem && nomeArquivoSpan && previewImagem) {
    inputImagem.addEventListener('change', function() {
      const arquivo = this.files[0];
      
      const nomeArquivo = arquivo ? arquivo.name : 'Nenhum arquivo selecionado';
      nomeArquivoSpan.textContent = nomeArquivo;

      if (arquivo) {
        const reader = new FileReader();
        reader.onload = function(e) {
          previewImagem.src = e.target.result;
          previewImagem.style.display = 'block';
        }
        reader.readAsDataURL(arquivo);
      } else {
        previewImagem.src = '#';
        previewImagem.style.display = 'none';
      }
    });
  }
</script>



<?php include __DIR__ . '/../frontend/includes/footer.php'; ?>
