<?php
include '../backend/conexao.php';

$pizzas_salgadas = $conn->query("SELECT * FROM sabores WHERE tipo_sabor = 'salgada'");
$pizzas_doces = $conn->query("SELECT * FROM sabores WHERE tipo_sabor = 'doce'");
$result_bebidas = $conn->query("SELECT * FROM bebidas");

// Depois do acesso verificado, incluir o header certo:
if (isset($_SESSION['usuario_id'])) {
    include('../frontend/includes/header_logado.php');
} else {
    include('../frontend/includes/header_deslogado.php');
}
?>

<section class="menu-section">
    <div class="menu-categories">
        <button onclick="scrollToSection('pizzas-salgadas')">Salgadas</button>
        <button onclick="scrollToSection('pizzas-doces')">Doces</button>
        <button onclick="scrollToSection('bebidas')">Ver Bebidas</button>
    </div>

    <div class="linha-decorativa">
        <span class="linha-texto">PIZZA SALGADAS</span>
    </div>

    <div class="pizza-menu">
        <?php while ($row = $pizzas_salgadas->fetch_assoc()): ?>
        <div class="pizza-item">
            <img src="<?= htmlspecialchars($row['imagem']) ?>" alt="<?= htmlspecialchars($row['nome']) ?>">
            <h3><?= htmlspecialchars($row['nome']) ?></h3>
            <div class="tamanhos">
                <p><strong>Tamanho P:</strong> R$ <?= number_format($row['preco_p'], 2, ',', '.') ?></p>
                <p><strong>Tamanho M:</strong> R$ <?= number_format($row['preco_m'], 2, ',', '.') ?></p>
                <p><strong>Tamanho G:</strong> R$ <?= number_format($row['preco_g'], 2, ',', '.') ?></p>
            </div>
            <p><?= htmlspecialchars($row['descricao']) ?></p>
            <a href="../frontend/login.php">
                <button class="add-to-cart">Faça login para comprar</button>
            </a>
        </div>
        <?php endwhile; ?>
    </div>

    <div class="linha-decorativa">
        <span class="linha-texto">PIZZA DOCES</span>
    </div>

    <div class="pizza-menu">
        <?php while ($row = $pizzas_doces->fetch_assoc()): ?>
        <div class="pizza-item">
            <img src="<?= htmlspecialchars($row['imagem']) ?>" alt="<?= htmlspecialchars($row['nome']) ?>">
            <h3><?= htmlspecialchars($row['nome']) ?></h3>
            <div class="tamanhos">
                <p><strong>Tamanho P:</strong> R$ <?= number_format($row['preco_p'], 2, ',', '.') ?></p>
                <p><strong>Tamanho M:</strong> R$ <?= number_format($row['preco_m'], 2, ',', '.') ?></p>
                <p><strong>Tamanho G:</strong> R$ <?= number_format($row['preco_g'], 2, ',', '.') ?></p>
            </div>
            <p><?= htmlspecialchars($row['descricao']) ?></p>
            <a href="../frontend/login.php">
                <button class="add-to-cart">Faça login para comprar</button>
            </a>
        </div>
        <?php endwhile; ?>
    </div>

    <div class="linha-decorativa">
        <span class="linha-texto">BEBIDAS</span>
    </div>

    <div class="bebida-menu">
        <?php while ($bebida = $result_bebidas->fetch_assoc()): ?>
        <div class="bebida-item">
            <img src="<?= htmlspecialchars($bebida['imagem']) ?>" alt="<?= htmlspecialchars($bebida['nome']) ?>">
            <h3><?= htmlspecialchars($bebida['nome']) ?></h3>
            <p class="preco">R$ <?= number_format($bebida['preco'], 2, ',', '.') ?></p>
            <p><?= htmlspecialchars($bebida['descricao']) ?></p>
            <a href="../frontend/login.php">
                <button class="add-to-cart">Faça login para comprar</button>
            </a>
        </div>
        <?php endwhile; ?>
    </div>
</section>

<?php include '../frontend/includes/footer.php'; ?>