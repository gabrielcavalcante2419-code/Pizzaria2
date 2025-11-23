<?php
$acesso_requerido = "logado";
include("../backend/verifica_acesso.php");

// Incluir header conforme status do login
if (isset($_SESSION['usuario_id'])) {
    include('includes/header_logado.php');
} else {
    include('includes/header_deslogado.php');
}
?>

<body>

<section class="menu-section-pg">
    <div class="checkout-container">
        <div class="checkout-steps">
            <div class="step">1. Carrinho</div>
            <div class="step">2. Pagamento</div>
            <div class="step active">3. Entrega</div>
        </div>
        <div id="mainContent">
            <h2>Acompanhamento do Pedido:</h2>
            <div id="meuDiv">
                <div class="progress-container">
                    <div class="progress-bar">
                        <div class="progress" id="progressBar"></div>
                    </div>
                </div>
                <div class="step-entrega" id="stepStatus">Status: Pedido Recebido</div>
                <div class="delivery-info">
                    <span class="delivery-name" id="deliveryName">Entregador: João Silva</span>
                    <span class="delivery-time" id="timeEstimate">Tempo estimado: 10 segundos (modo teste)</span>
                </div>
            </div>

            <div id="noOrders" class="no-orders-message">
                <p>Você não tem pedidos feitos agora.</p>
            </div>
        </div>

        <div id="sidebar">
            <div class="entrega-container">
                <h2>Histórico de Pedidos</h2>
                <div class='linha-decorativa-entrega'></div>

                <?php
                include("../backend/conexao.php");

                $usuario_id = $_SESSION['usuario_id'];

                // Paginação
                $pagina_pedidos = isset($_GET['pagina_pedidos']) ? (int)$_GET['pagina_pedidos'] : 1;
                $limite_por_pagina = 5;
                $offset = ($pagina_pedidos - 1) * $limite_por_pagina;

                // Total de pedidos
                $sqlTotal = "SELECT COUNT(*) as total FROM pedidos WHERE usuario_id = ?";
                $stmtTotal = $conn->prepare($sqlTotal);
                $stmtTotal->bind_param("i", $usuario_id);
                $stmtTotal->execute();
                $resultTotal = $stmtTotal->get_result();
                $totalPedidos = $resultTotal->fetch_assoc()['total'];

                $totalPaginasPedidos = ceil($totalPedidos / $limite_por_pagina);

                // Pedidos com LIMIT
                $sqlPedidos = "SELECT * FROM pedidos WHERE usuario_id = ? ORDER BY data_pedido DESC LIMIT ? OFFSET ?";
                $stmtPedidos = $conn->prepare($sqlPedidos);
                $stmtPedidos->bind_param("iii", $usuario_id, $limite_por_pagina, $offset);
                $stmtPedidos->execute();
                $resultPedidos = $stmtPedidos->get_result();

                if ($resultPedidos->num_rows > 0) {
                    while ($pedido = $resultPedidos->fetch_assoc()) {
                        echo "<div class='pedido-box-entrega'>";
                        echo "<h3>Pedido</h3>";

                        echo "<div class='detalhes'>";
                        echo "<strong>Data:</strong> " . date("d/m/Y H:i", strtotime($pedido['data_pedido'])) . "<br>";
                        echo "<strong>Pagamento:</strong> " . htmlspecialchars($pedido['metodo_pagamento']) . "<br>";
                        echo "</div>";

                        // Itens do pedido
                        $sqlItens = "SELECT * FROM itens_pedido WHERE pedido_id = ?";
                        $stmtItens = $conn->prepare($sqlItens);
                        $stmtItens->bind_param("i", $pedido['id']);
                        $stmtItens->execute();
                        $resultItens = $stmtItens->get_result();

                        echo "<table>
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th>Preço Unitário</th>
                                        <th>Quantidade</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>";
                        while ($item = $resultItens->fetch_assoc()) {
                            echo "<tr>
                                    <td>" . htmlspecialchars($item['nome_item']) . "</td>
                                    <td>R$ " . number_format($item['preco_unitario'], 2, ',', '.') . "</td>
                                    <td>" . $item['quantidade'] . "</td>
                                    <td>R$ " . number_format($item['subtotal'], 2, ',', '.') . "</td>
                                </tr>";
                        }
                        echo "</tbody></table>";

                        echo "<div class='detalhes'>";
                        echo "<span class='status'>Status: " . htmlspecialchars($pedido['status']) . "</span><br>";
                        echo "<span class='total'>Total: R$ " . number_format($pedido['total'], 2, ',', '.') . "</span>";
                        echo "</div>";

                        echo "</div>"; // fim do pedido-box
                        echo "<div class='linha-decorativa-entrega'></div>";
                    }
                } else {
                    echo "<p>Nenhum pedido encontrado.</p>";
                }
                ?>

                <!-- Paginação -->
                <?php if ($totalPaginasPedidos > 1): ?>
                    <div class="paginacao-container">
                        <div class="paginacao">
                            <?php 
                            $inicio = max(1, $pagina_pedidos - 2);
                            $fim = min($totalPaginasPedidos, $pagina_pedidos + 2);

                            if ($inicio > 1): ?>
                                <a href="?pagina_pedidos=1" class="pagina-link">1</a>
                                <?php if ($inicio > 2): ?>
                                    <span class="pagina-link">...</span>
                                <?php endif; ?>
                            <?php endif; ?>

                            <?php for ($i = $inicio; $i <= $fim; $i++): ?>
                                <a href="?pagina_pedidos=<?= $i ?>" class="pagina-link <?= $i == $pagina_pedidos ? 'ativo' : '' ?>">
                                    <?= $i ?>
                                </a>
                            <?php endfor; ?>

                            <?php if ($fim < $totalPaginasPedidos): ?>
                                <?php if ($fim < $totalPaginasPedidos - 1): ?>
                                    <span class="pagina-link">...</span>
                                <?php endif; ?>
                                <a href="?pagina_pedidos=<?= $totalPaginasPedidos ?>" class="pagina-link">
                                    <?= $totalPaginasPedidos ?>
                                </a>
                            <?php endif; ?>
                        </div>

                        <div class="paginacao-navegacao">
                            <?php if ($pagina_pedidos > 1): ?>
                                <a href="?pagina_pedidos=1" class="pagina-link">
                                    <i class="fas fa-angle-double-left"></i> Primeira
                                </a>
                                <a href="?pagina_pedidos=<?= $pagina_pedidos - 1 ?>" class="pagina-link">
                                    <i class="fas fa-angle-left"></i> Anterior
                                </a>
                            <?php endif; ?>

                            <?php if ($pagina_pedidos < $totalPaginasPedidos): ?>
                                <a href="?pagina_pedidos=<?= $pagina_pedidos + 1 ?>" class="pagina-link">
                                    Próxima <i class="fas fa-angle-right"></i>
                                </a>
                                <a href="?pagina_pedidos=<?= $totalPaginasPedidos ?>" class="pagina-link">
                                    Última <i class="fas fa-angle-double-right"></i>
                                </a>
                            <?php endif; ?>
                        </div>

                        <div class="paginacao-info">
                            Página <?= $pagina_pedidos ?> de <?= $totalPaginasPedidos ?> | Total de pedidos: <?= $totalPedidos ?>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section>

<script src="../frontend/js/entrega.js"></script>
<?php include '../frontend/includes/footer.php'; ?>
