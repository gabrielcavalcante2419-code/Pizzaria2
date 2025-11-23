<?php
$acesso_requerido = "logado";
include("../backend/verifica_acesso.php");
include("../backend/conexao.php");

$pizzas_salgadas = $conn->query("SELECT * FROM sabores WHERE tipo_sabor = 'salgada'");
$pizzas_doces = $conn->query("SELECT * FROM sabores WHERE tipo_sabor = 'doce'");
$result_bebidas = $conn->query("SELECT * FROM bebidas");

include('../frontend/includes/header_logado.php');

?>

<body>
    <section class="menu-section">
        <div class="menu-container">
            <div class="linha-decorativa"></div>
            <div class="menu-categories">
                <div class="menu-buttons">
                    <button onclick="scrollToSection('pizzas-salgadas')">Salgadas</button>
                    <button onclick="scrollToSection('pizzas-doces')">Doces</button>
                    <button onclick="scrollToSection('bebidas')">Bebidas</button>
                </div>

                <?php
                if (in_array($cargo, ['admin_master', 'gerente'])):?>
                    <div class="admin-button">
                        <a href="../frontend/pizza_adm.php" class="adicionar_pizza_btn">
                            <i class="fa fa-plus"></i> Adicionar Sabor
                        </a>
                    </div>
                <?php endif; ?>
            </div>
    
            <div class="linha-decorativa" id= "pizzas-salgadas">
                <span class="linha-texto">PIZZA SALGADAS</span>
            </div>
                
            <div class="pizza-menu">
                <?php while ($row = $pizzas_salgadas->fetch_assoc()): ?>
                    <div class="pizza-item">
                        <img src="<?= htmlspecialchars($row['imagem']) ?>" alt="<?= htmlspecialchars($row['nome']) ?>">
                        <h3><?= htmlspecialchars($row['nome']) ?></h3>
                        <div class="tamanhos">
                            <label><input type="radio" name="tamanho-<?= $row['id'] ?>" value="<?= $row['preco_p'] ?>" checked> P - R$ <?= number_format($row['preco_p'], 2, ',', '.') ?></label><br>
                            <label><input type="radio" name="tamanho-<?= $row['id'] ?>" value="<?= $row['preco_m'] ?>"> M - R$ <?= number_format($row['preco_m'], 2, ',', '.') ?></label><br>
                            <label><input type="radio" name="tamanho-<?= $row['id'] ?>" value="<?= $row['preco_g'] ?>"> G - R$ <?= number_format($row['preco_g'], 2, ',', '.') ?></label>
                        </div>
                        <p><?= htmlspecialchars($row['descricao']) ?></p>
                        <button class="add-to-cart"
                            data-id="<?= $row['id'] ?>"
                            data-name="<?= htmlspecialchars($row['nome']) ?>"
                            data-group="tamanho-<?= $row['id'] ?>">
                            Peça Agora
                        </button>
                    </div>
                <?php endwhile; ?>
            </div>

            <div class="linha-decorativa" id= "pizzas-doces" >
                <span class="linha-texto">PIZZA DOCES</span>
            </div>

            <div class="pizza-menu">
                <?php while ($row = $pizzas_doces->fetch_assoc()): ?>
                    <div class="pizza-item">
                        <img src="<?= htmlspecialchars($row['imagem']) ?>" alt="<?= htmlspecialchars($row['nome']) ?>">
                        <h3><?= htmlspecialchars($row['nome']) ?></h3>
                        <div class="tamanhos">
                            <label><input type="radio" name="tamanho-<?= $row['id'] ?>" value="<?= $row['preco_p'] ?>" checked> P - R$ <?= number_format($row['preco_p'], 2, ',', '.') ?></label><br>
                            <label><input type="radio" name="tamanho-<?= $row['id'] ?>" value="<?= $row['preco_m'] ?>"> M - R$ <?= number_format($row['preco_m'], 2, ',', '.') ?></label><br>
                            <label><input type="radio" name="tamanho-<?= $row['id'] ?>" value="<?= $row['preco_g'] ?>"> G - R$ <?= number_format($row['preco_g'], 2, ',', '.') ?></label>
                        </div>
                        <p><?= htmlspecialchars($row['descricao']) ?></p>
                        <button class="add-to-cart"
                            data-id="<?= $row['id'] ?>"
                            data-name="<?= htmlspecialchars($row['nome']) ?>"
                            data-group="tamanho-<?= $row['id'] ?>">
                            Peça Agora
                        </button>
                    </div>
                <?php endwhile; ?>
            </div>

            <div class="linha-decorativa" id= "bebidas" >
                <span class="linha-texto">BEBIDAS</span>
            </div>

            <?php if ($result_bebidas && $result_bebidas->num_rows > 0): ?>
            <div class="bebida-menu">
                <?php while ($row = $result_bebidas->fetch_assoc()): ?>
                    <div class="bebida-item">
                        <img src="<?= htmlspecialchars($row['imagem']) ?>" alt="<?= htmlspecialchars($row['nome']) ?>" width="150">
                        <h3><?= htmlspecialchars($row['nome']) ?></h3>
                        <p class="preco">R$ <?= number_format($row['preco'], 2, ',', '.') ?></p>
                        <p><?= htmlspecialchars($row['descricao']) ?></p>
                        <button class="add-to-cart"
                            data-id="<?= $row['id'] ?>"
                            data-name="<?= htmlspecialchars($row['nome']) ?>"
                            data-price="<?= $row['preco'] ?>">
                            Adicionar Bebida
                        </button>
                    </div>
                <?php endwhile; ?>
            </div>
            <?php endif; ?>

            <div class="linha-decorativa"></div>
        </div>

    </section>

<?php include '../frontend/includes/footer.php'; ?>
