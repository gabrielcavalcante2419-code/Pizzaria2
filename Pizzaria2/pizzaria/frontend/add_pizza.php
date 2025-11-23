<?php
$acesso_requerido = "admin_master";
include("../backend/verifica_acesso.php");
include '../backend/conexao.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $tipo = $_POST['tipo'];
    $nome = trim($_POST['nome']);
    $descricao = trim($_POST['descricao']);
    $imagem = $_FILES['imagem'];
    $caminhoImagem = '';

    // Formata nome para nome de arquivo
    $nomeFormatado = strtolower(preg_replace('/[^a-z0-9]/', '_', $nome));
    $extensaoImagem = pathinfo($imagem['name'], PATHINFO_EXTENSION);
    $nomeImagemPadrao = $nomeFormatado . '.' . $extensaoImagem;
    $caminhoImagemPadrao = '../frontend/uploads/' . $nomeImagemPadrao;

    // Verifica se já existe imagem com esse nome
    if (file_exists($caminhoImagemPadrao)) {
        $caminhoImagem = $caminhoImagemPadrao;
    } elseif ($imagem['error'] === UPLOAD_ERR_OK) {
        $caminhoImagem = $caminhoImagemPadrao;
        move_uploaded_file($imagem['tmp_name'], $caminhoImagem);
    } else {
        // Imagem padrão caso nenhuma seja enviada
        $caminhoImagem = '../frontend/uploads/foto_padrao.png';
    }

    if ($tipo === 'pizza') {
        $preco_p = $_POST['preco_p'];
        $preco_m = $_POST['preco_m'];
        $preco_g = $_POST['preco_g'];
        $tipo_sabor = $_POST['tipo_sabor'];

        $stmt = $conn->prepare("INSERT INTO sabores (nome, preco_p, preco_m, preco_g, descricao, imagem, tipo_sabor) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sdddsss", $nome, $preco_p, $preco_m, $preco_g, $descricao, $caminhoImagem, $tipo_sabor);
    } else {
        $preco = $_POST['preco'];
        $stmt = $conn->prepare("INSERT INTO bebidas (nome, preco, descricao, imagem) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sdss", $nome, $preco, $descricao, $caminhoImagem);
    }

    if ($stmt->execute()) {
        header("Location: pizza_adm.php");
        exit;
    } else {
        echo "Erro ao inserir no banco.";
    }
}

include('includes/header_logado.php');
?>

<body>
    <section class="menu-section-form">
        <div class="add-pizza-container">
            <div class="add-pizza-form">
                <div class="linha-decorativa-form">
                    <span class="linha-texto-form"><h1>CADASTRAR NOVO PRODUTO</h1></span>
                </div>
                <form action="" method="post" enctype="multipart/form-data">
                    <div class="input-group-cads centralizado">

                    <div class="foto-e-acoes">
                        <!-- Botão de upload -->
                        <div class="lado-esquerdo">
                            <label class="custom-file-input" for="imagemInput">Escolher nova foto</label>
                            <input type="file" name="imagem" id="imagemInput" required><br>
                            <span id="nomeArquivo">Nenhum arquivo selecionado</span>
                        </div>

                        <!-- Foto atual -->
                        <div class="foto-preview-container">
                            <img id="previewImagem" src="#" class="user-photo-preview">
                        </div>

                    </div>
                </div>
                    <label>Tipo:
                        <select class="input-adm-box" name="tipo" id="tipo" onchange="alternarCampos()">
                            <option value="pizza">Pizza</option>
                            <option value="bebida">Bebida</option>
                        </select>
                    </label>

                    <label>Nome: <input type="text" name="nome" placeholder="Nome Do Produto" required></label>
                        
                    <label>Descrição: <textarea name="descricao" placeholder="Descrição Do Produto" required></textarea></label>
                        
                    <div id="pizzaCampos">
                        <label>Categoria:
                            <select name="tipo_sabor" class="input-adm-box">
                                <option value="salgada">Salgada</option>
                                <option value="doce">Doce</option>
                            </select>
                        </label>
                        <label>Preço P: <input type="number" step="0.01" name="preco_p"  placeholder="Preço Do Produto Pequeno"></label>
                        <label>Preço M: <input type="number" step="0.01" name="preco_m"  placeholder="Preço Do Produto Medio"></label>
                        <label>Preço G: <input type="number" step="0.01" name="preco_g"  placeholder="Preço Do Produto Grande"></label>
                    </div>

                    <div id="bebidaCampos" style="display:none;">
                        <label>Preço: <input type="number" step="0.01" name="preco"></label>
                    </div>

                    <button class="btn-add-form" type="submit" value="Salvar">salvar</button>
                    <a href="../frontend/pizza_adm.php" class="back-btn">Cancelar</a>
                </form>
            </div> 
        </div>
    </section>      

    <script src="../frontend/js/add_pizza.js"></script>

<?php include '../frontend/includes/footer.php'; ?>