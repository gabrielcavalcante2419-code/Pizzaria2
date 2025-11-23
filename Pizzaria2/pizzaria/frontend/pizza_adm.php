<?php
$acesso_requerido = "admin_master";
include("../backend/verifica_acesso.php");
include '../backend/conexao.php';

// Consulta para pizzas (sabores)
$sql_sabores = "SELECT * FROM sabores";
$result_sabores = $conn->query($sql_sabores);

// Consulta para bebidas
$sql_bebidas = "SELECT * FROM bebidas";
$result_bebidas = $conn->query($sql_bebidas);

include('includes/header_logado.php'); 
?>

    <section class="menu-section-pizza-adm">
        <div class="log-container">
            <div class="linha-pizza-adm">
                <span class="linha-texto-pizza-adm">MENU DAS PIZZA</span>
            </div>

            <div class="menu-categories">
                <a class="button-add-pizza" href="add_pizza.php">Adicionar Pizza ou Bebida</a>
            </div>

            <div class="linha-pizza-adm" id= "pizzas-salgadas">
                <span class="linha-texto-pizza-adm">TODAS AS PIZZAS</span>
            </div>

            <div class="pizza-container-adm">
                <?php while ($row = $result_sabores->fetch_assoc()): ?>
                    <div class="pizza-item-adm">
                        <?php if (!empty($row['imagem'])): ?>
                            <img src="<?= htmlspecialchars($row['imagem']) ?>" alt="Imagem da pizza" style="max-width: 150px; border-radius: 10px; margin-bottom: 10px;">
                        <?php endif; ?>
                        <h3><?= htmlspecialchars($row['nome']) ?></h3>
                        <p class="tamanhos">P: R$ <?= number_format($row['preco_p'], 2, ',', '.') ?></p>
                        <p class="tamanhos">M: R$ <?= number_format($row['preco_m'], 2, ',', '.') ?></p>
                        <p class="tamanhos">G: R$ <?= number_format($row['preco_g'], 2, ',', '.') ?></p>
                        <p><?= htmlspecialchars($row['descricao']) ?></p>
                        <a class="editar-bt" href="editar_pizza.php?id=<?= $row['id'] ?>&tipo=pizza">Editar</a>
                        <a class="excluir-bt" href="../backend/excluir_item.php?id=<?= $row['id'] ?>&tipo=pizza" onclick="return confirm('Deseja realmente excluir esta pizza?')">Excluir</a>
                    </div>
                <?php endwhile; ?>
            </div>

            <div class="linha-pizza-adm" id= "pizzas-salgadas">
                <span class="linha-texto-pizza-adm">TODAS AS BEBIDAS</span>
            </div>

            <div class="pizza-container-adm">
                <?php while ($bebida = $result_bebidas->fetch_assoc()): ?>
                    <div class="pizza-item-adm">
                        <?php if (!empty($bebida['imagem'])): ?>
                            <img src="<?= htmlspecialchars($bebida['imagem']) ?>" alt="Imagem da bebida" style="max-width: 150px; border-radius: 10px; margin-bottom: 10px;">
                        <?php endif; ?>
                        <h3><?= htmlspecialchars($bebida['nome']) ?></h3>
                        <p>Preço: R$ <?= number_format($bebida['preco'], 2, ',', '.') ?></p>
                        <p><?= htmlspecialchars($bebida['descricao']) ?></p>
                        <a class="editar-bt" href="editar_pizza.php?id=<?= $bebida['id'] ?>&tipo=bebida">Editar</a>
                        <a class="excluir-bt" href="../backend/excluir_item.php?id=<?= $bebida['id'] ?>&tipo=bebida" onclick="return confirm('Deseja realmente excluir esta bebida?')">Excluir</a>
                    </div>
                <?php endwhile; ?>
            </div>

            <div class="linha-pizza-adm" id= "pizzas-salgadas"></div>
        </div>

    </section>

<?php include '../frontend/includes/footer.php'; ?>
