<?php
$acesso_requerido = "admin_master";
include("../backend/verifica_acesso.php");
include("../backend/conexao.php");

$id_usuario = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id_usuario) {
    die("ID de usuário inválido.");
}

// Página atual e limites
$pagina_atual = isset($_GET['pagina']) ? max(1, intval($_GET['pagina'])) : 1;
$limite = 5; // ALTERADO AQUI: de 10 para 5
$offset = ($pagina_atual - 1) * $limite;

// Buscar nome do usuário
$sql_nome = "SELECT nome FROM usuarios WHERE id = ?";
$stmt_nome = $conn->prepare($sql_nome);
$stmt_nome->bind_param("i", $id_usuario);
$stmt_nome->execute();
$result_nome = $stmt_nome->get_result();
$nome_usuario = ($result_nome->num_rows > 0) ? $result_nome->fetch_assoc()['nome'] : "Usuário não encontrado";

// Total de pedidos
$stmt_total = $conn->prepare("SELECT COUNT(*) as total FROM pedidos WHERE usuario_id = ?");
$stmt_total->bind_param("i", $id_usuario);
$stmt_total->execute();
$result_total = $stmt_total->get_result();
$total_pedidos = $result_total->fetch_assoc()['total'];
$total_paginas = ceil($total_pedidos / $limite);

// Buscar pedidos com limite
$sql_pedidos = "SELECT * FROM pedidos WHERE usuario_id = ? ORDER BY data_pedido DESC LIMIT ? OFFSET ?";
$stmt_pedidos = $conn->prepare($sql_pedidos);
$stmt_pedidos->bind_param("iii", $id_usuario, $limite, $offset);
$stmt_pedidos->execute();
$result_pedidos = $stmt_pedidos->get_result();

// Pedidos por período
$hoje = date('Y-m-d');
$intervalos = [
    'ano' => date('Y-m-d', strtotime('-1 year')),
    'mes' => date('Y-m-d', strtotime('-1 month')),
    'semana' => date('Y-m-d', strtotime('-1 week')),
];

$pedidos_por_periodo = [];
foreach ($intervalos as $chave => $data_inicio) {
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM pedidos WHERE usuario_id = ? AND data_pedido BETWEEN ? AND ?");
    $stmt->bind_param("iss", $id_usuario, $data_inicio, $hoje);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $pedidos_por_periodo[$chave] = $result['total'];
}

// Sabores mais pedidos
$stmt_sabores = $conn->prepare("
    SELECT nome_item, SUM(quantidade) as total 
    FROM itens_pedido 
    WHERE pedido_id IN (SELECT id FROM pedidos WHERE usuario_id = ?) 
    GROUP BY nome_item 
    ORDER BY total DESC 
    LIMIT 5
");
$stmt_sabores->bind_param("i", $id_usuario);
$stmt_sabores->execute();
$result_sabores = $stmt_sabores->get_result();
$sabores_mais_pedidos = [];
while ($row = $result_sabores->fetch_assoc()) {
    $sabores_mais_pedidos[] = $row;
}

include('includes/header_logado.php');
?>

<section class="menu-section-historico">
    <div class="historico-container">

        <div class="linha-decorativa-adm">
            <span class="linha-texto-adm">HISTORICO DE COMPRAS</span>
        </div>

        <h2>ID #<?= $id_usuario ?> <?= htmlspecialchars($nome_usuario) ?></h2>

        <div class="linha-decorativa-adm"></div>

        <div class="resumo-pedidos">
            <?php if (!empty($sabores_mais_pedidos)): ?>
                <div class="resumo-bloco">
                    <h3>Sabores Mais Pedidos</h3>
                    <ul>
                        <?php foreach ($sabores_mais_pedidos as $sabor): ?>
                            <li><?= htmlspecialchars($sabor['nome_item']) ?> - <?= $sabor['total'] ?> unidades</li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="resumo-bloco">
                <p><strong>Total de Pedidos:</strong> <?= $total_pedidos ?></p>
                <ul>
                    <li>Último Ano: <?= $pedidos_por_periodo['ano'] ?> pedidos</li>
                    <li>Último Mês: <?= $pedidos_por_periodo['mes'] ?> pedidos</li>
                    <li>Última Semana: <?= $pedidos_por_periodo['semana'] ?> pedidos</li>
                </ul>
            </div>
        </div>

        <div class="linha-decorativa-adm"></div>

        <?php if ($result_pedidos->num_rows > 0): ?>
            <?php while ($pedido = $result_pedidos->fetch_assoc()): ?>
                <div class="pedido-box">
                    <h3>Pedido #<?= $pedido['id'] ?></h3>
                    <div class="detalhes">
                        <strong>Data:</strong> <?= date('d/m/Y H:i', strtotime($pedido['data_pedido'])) ?><br>
                        <strong>Pagamento:</strong> <?= htmlspecialchars($pedido['metodo_pagamento']) ?>
                    </div>

                    <table>
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Preço Unitário</th>
                                <th>Quantidade</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $stmt_itens = $conn->prepare("SELECT * FROM itens_pedido WHERE pedido_id = ?");
                        $stmt_itens->bind_param("i", $pedido['id']);
                        $stmt_itens->execute();
                        $result_itens = $stmt_itens->get_result();
                        while ($item = $result_itens->fetch_assoc()):
                        ?>
                            <tr>
                                <td><?= htmlspecialchars($item['nome_item']) ?></td>
                                <td>R$ <?= number_format($item['preco_unitario'], 2, ',', '.') ?></td>
                                <td><?= $item['quantidade'] ?></td>
                                <td>R$ <?= number_format($item['subtotal'], 2, ',', '.') ?></td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>

                    <div class="detalhes">
                        <span class="status">Status: <?= htmlspecialchars($pedido['status']) ?></span><br>
                        <span class="total">Total: R$ <?= number_format($pedido['total'], 2, ',', '.') ?></span>
                    </div>
                </div>

                <div class="linha-decorativa-adm"></div>
            <?php endwhile; ?>

            <!-- PAGINAÇÃO -->
            <div class="paginacao-navegacao">
                <?php if ($pagina_atual > 1): ?>
                    <a href="?id=<?= $id_usuario ?>&pagina=1" class="pagina-link">
                        <i class="fas fa-angle-double-left"></i> Primeira
                    </a>
                    <a href="?id=<?= $id_usuario ?>&pagina=<?= $pagina_atual - 1 ?>" class="pagina-link">
                        <i class="fas fa-angle-left"></i> Anterior
                    </a>
                <?php endif; ?>

                <?php if ($pagina_atual < $total_paginas): ?>
                    <a href="?id=<?= $id_usuario ?>&pagina=<?= $pagina_atual + 1 ?>" class="pagina-link">
                        Próxima <i class="fas fa-angle-right"></i>
                    </a>
                    <a href="?id=<?= $id_usuario ?>&pagina=<?= $total_paginas ?>" class="pagina-link">
                        Última <i class="fas fa-angle-double-right"></i>
                    </a>
                <?php endif; ?>
            </div>

            <div class="paginacao-info">
                Página <?= $pagina_atual ?> de <?= $total_paginas ?> | Total de pedidos: <?= $total_pedidos ?>
            </div>

        <?php else: ?>
            <p>Nenhuma compra encontrada para este usuário.</p>
        <?php endif; ?>
    </div>
</section>

