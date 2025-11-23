<?php
session_start();
include("../backend/conexao.php");

// Verifica se o usuário é admin_master para acessar esta página
if (!isset($_SESSION['usuario_cargo']) || $_SESSION['usuario_cargo'] !== 'admin_master') {
    header("Location: index.php");
    exit;
}

// --- Configurações de paginação ---
$limite = 10;

// --- Paginação Usuários ---
$pagina_usuarios = isset($_GET['pagina_usuarios']) ? (int) $_GET['pagina_usuarios'] : 1;
$offset_usuarios = ($pagina_usuarios - 1) * $limite;

// Total de usuários para paginação
$totalUsuarios = $conn->query("SELECT COUNT(*) as total FROM usuarios")->fetch_assoc()['total'];
$totalPaginasUsuarios = ceil($totalUsuarios / $limite);

// Busca usuários com limite e offset, selecionando a coluna correta 'cargo'
$resultUsuarios = $conn->query("SELECT id, nome, login, email, nome_mae, data_nascimento, cpf, telefone, endereco, complemento, cep, cargo FROM usuarios LIMIT $limite OFFSET $offset_usuarios");

// --- Paginação Logs ---
$pagina_logs = isset($_GET['pagina_logs']) ? (int) $_GET['pagina_logs'] : 1;
$offset_logs = ($pagina_logs - 1) * $limite;

// Total de logs para paginação
$totalLogs = $conn->query("SELECT COUNT(*) as total FROM logs")->fetch_assoc()['total'];
$totalPaginasLogs = ceil($totalLogs / $limite);

// Busca logs, com nome do usuário relacionado
$resultLogs = $conn->query("
    SELECT logs.*, usuarios.nome AS nome_usuario , usuarios.cargo 
    FROM logs 
    LEFT JOIN usuarios ON logs.usuario_id = usuarios.id 
    ORDER BY data_hora DESC 
    LIMIT $limite OFFSET $offset_logs
");

// Função de busca de usuários (com prepared statements)
function buscarUsuarios($termo) {
    global $conn;

    $busca = "%$termo%";

    if (is_numeric($termo)) {
        $stmt = $conn->prepare("
            SELECT * FROM usuarios 
            WHERE id = ? OR 
                  nome LIKE ? OR 
                  login LIKE ? OR 
                  email LIKE ? OR 
                  data_nascimento LIKE ? OR 
                  cpf LIKE ? OR 
                  telefone LIKE ? OR 
                  endereco LIKE ? OR 
                  complemento LIKE ? OR 
                  cep LIKE ? OR 
                  cargo LIKE ?
        ");
        $stmt->bind_param("sssssssssss", $termo, $busca, $busca, $busca, $busca, $busca, $busca, $busca, $busca, $busca, $busca);
    } else {
        $stmt = $conn->prepare("
            SELECT * FROM usuarios 
            WHERE nome LIKE ? OR 
                  login LIKE ? OR 
                  email LIKE ? OR 
                  data_nascimento LIKE ? OR 
                  cpf LIKE ? OR 
                  telefone LIKE ? OR 
                  endereco LIKE ? OR 
                  complemento LIKE ? OR 
                  cep LIKE ? OR 
                  cargo LIKE ?
        ");
        $stmt->bind_param("ssssssssss", $busca, $busca, $busca, $busca, $busca, $busca, $busca, $busca, $busca, $busca);
    }

    $stmt->execute();
    $resultado = $stmt->get_result();

    $usuarios = [];
    while ($linha = $resultado->fetch_assoc()) {
        $usuarios[] = $linha;
    }

    return $usuarios;
}

// Processa a busca via POST
$nome = isset($_POST['nome_busca']) ? trim($_POST['nome_busca']) : '';
$usuariosBuscados = !empty($nome) ? buscarUsuarios($nome) : [];

// Indicadores
$valorSemana = $conn->query("SELECT SUM(total) AS total FROM pedidos WHERE data_pedido >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetch_assoc()['total'] ?? 0;
$pedidosSemana = $conn->query("SELECT COUNT(*) AS total FROM pedidos WHERE data_pedido >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetch_assoc()['total'];
$totalUsuarios = $conn->query("SELECT COUNT(*) as total FROM usuarios")->fetch_assoc()['total'] ?? 0;

// Pizzas (baseadas em nomes com hífen '-')
$pizzasQuery = $conn->query("
    SELECT nome_item AS sabor, SUM(quantidade) AS total
    FROM itens_pedido
    WHERE nome_item LIKE '%-%'
    GROUP BY sabor
    ORDER BY total DESC
");

$pizzaData = [];
while ($row = $pizzasQuery->fetch_assoc()) {
    $pizzaData[] = $row;
}

// Bebidas (assumindo que não têm '-')
$bebidasQuery = $conn->query("
    SELECT nome_item AS nome, SUM(quantidade) AS total
    FROM itens_pedido
    WHERE nome_item NOT LIKE '%-%'
    GROUP BY nome
    ORDER BY total DESC
");

$bebidaData = [];
while ($row = $bebidasQuery->fetch_assoc()) {
    $bebidaData[] = $row;
}

//todosos pedidos
$result = $conn->query("
    SELECT SUM(quantidade) AS total_vendidos
    FROM itens_pedido
    INNER JOIN pedidos ON itens_pedido.pedido_id = pedidos.id
    WHERE pedidos.data_pedido >= DATE_SUB(NOW(), INTERVAL 7 DAY)
");

$quantidadeVendidaSemana = $result->fetch_assoc()['total_vendidos'] ?? 0;

include('includes/header_logado.php');

?>

<!-- Script para salvar e restaurar posição da página -->
<script>
// Salva a posição antes de enviar o formulário
function salvarPosicao() {
    sessionStorage.setItem('scrollPosition', window.pageYOffset);
}

// Restaura a posição após o carregamento da página
window.addEventListener('load', function() {
    const savedPosition = sessionStorage.getItem('scrollPosition');
    if (savedPosition) {
        window.scrollTo(0, parseInt(savedPosition));
        // Remove a posição salva para não interferir em outras navegações
        sessionStorage.removeItem('scrollPosition');
    }
});
</script>

<section class="menu-section-log">
    <div class="log-container">

        <!-- Âncora para a seção de busca -->
        <div id="secao-busca" class="linha-decorativa-adm">
            <span class="linha-texto-adm">BUSCAR USUARIOS</span>
        </div>

        <div class="busca-container-gerente">
            <form method="POST" class="form-busca-gerente" onsubmit="salvarPosicao()">
                <input type="text" name="nome_busca" id="nome_busca" placeholder="Buscar por nome ou login:" value="<?= htmlspecialchars($nome) ?>">
                <div class="botao-container-gerente">
                    <button type="submit" name="buscar" class="btn-buscar-gerente-busq">Buscar</button>
                    <button type="button" id="btn-limpar" class="btn-limpar-gerente-busq">Limpar</button>
                </div>
            </form>

            <?php if (isset($_POST['buscar'])): ?>
                <div class="resultado-busca">
                    Foram encontrados <?= count($usuariosBuscados) ?> resultado(s) para: "<strong><?= htmlspecialchars($nome) ?></strong>"
                </div>
            <?php endif; ?>
        </div>

        <?php if (!empty($usuariosBuscados)): ?>
            <div class="linha-decorativa-adm">
                <span class="linha-texto-adm">RESULTADO DA BUSCA</span>
            </div>
            <table class="user-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Login</th>
                        <th>Email</th>
                        <th>Nascimento</th> 
                        <th>CPF</th>
                        <th>Telefone</th>
                        <th>Nível</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuariosBuscados as $user): ?>
                        <tr>
                            <td><?= htmlspecialchars($user['id']) ?></td>
                            <td><?= htmlspecialchars($user['nome']) ?></td>
                            <td><?= htmlspecialchars($user['login']) ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td><?= htmlspecialchars($user['data_nascimento']) ?></td>
                            <td><?= htmlspecialchars($user['cpf']) ?></td>
                            <td><?= htmlspecialchars($user['telefone']) ?></td>
                            <td>
                                <?php
                                $cargo = $user['cargo'];

                                if ($cargo === 'admin_master') {
                                    echo '<span class="admin-badge">Admin Master</span>';
                                } elseif ($cargo === 'gerente') {
                                    echo '<span class="gerente-badge">Gerente</span>';
                                } elseif ($cargo === 'funcionario') {
                                    echo '<span class="funcionario-badge">Funcionário</span>';
                                } else {
                                    echo '<span class="usuario-badge">Usuário</span>';
                                }
                                ?>
                            </td>
                            <td>
                                <a href="adm_editar_usuario.php?id=<?= $user['id'] ?>" class="btn-editar">Editar</a>
                                <a href="../backend/excluir_usuario.php?id=<?= $user['id'] ?>" class="btn-excluir" onclick="return confirm('Tem certeza que deseja excluir este usuário?');">Excluir</a>
                                <a href="historico_compras.php?id=<?= $user['id'] ?>" class="btn-historico">Histórico</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <div class="linha-decorativa-adm">
            <span class="linha-texto-adm">DASHBOARD</span>
        </div>

        <div style="display:flex; gap:20px; flex-wrap:wrap;">
            <div class="card small">
                <h3>Total de Usuários</h3>
                <p><strong><?= $totalUsuarios ?></strong></p>
            </div>
            <div class="card small">
                <h3>Pedidos na Semana (Usuarios)</h3>
                <p><strong><?= $pedidosSemana ?></strong></p>
            </div>
            <div class="card small">
                <h3>Vendas na Semana</h3>
                <p><strong>R$ <?= number_format($valorSemana, 2, ',', '.') ?></strong></p>
            </div>
            <div class="card small">
                <h3>Itens Vendidos (7 dias)</h3>
                <p><strong><?= $quantidadeVendidaSemana ?></strong></p>
            </div>
        </div>

        <div class="linha-decorativa-adm"></div>

        <div class="dashboard-graficos" style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: space-between;">
            <div class="card" style="flex: 1; min-width: 300px;">
                <h3 style="text-align: center;">🍕 Pizzas Mais Vendidas</h3>
                <canvas id="pizzaChart" height="200"></canvas>
            </div>

            <div class="card" style="flex: 1; min-width: 300px;">
                <h3 style="text-align: center;">🥤 Bebidas Mais Vendidas</h3>
                <canvas id="bebidaChart" height="200"></canvas>
            </div>
        </div>

            <div class="linha-decorativa-adm">
                <span class="linha-texto-adm">TODOS OS USUÁRIOS</span>
            </div>

            <table class="user-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Login</th>
                        <th>Email</th>
                        <th>Nascimento</th> 
                        <th>CPF</th>
                        <th>Telefone</th>
                        <th>Nível</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($user = $resultUsuarios->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($user['id']) ?></td>
                            <td><?= htmlspecialchars($user['nome']) ?></td>
                            <td><?= htmlspecialchars($user['login']) ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td><?= htmlspecialchars($user['data_nascimento']) ?></td>
                            <td><?= htmlspecialchars($user['cpf']) ?></td>
                            <td><?= htmlspecialchars($user['telefone']) ?></td>
                            <td>
                                <?php
                                $cargo = $user['cargo'];

                                if ($cargo === 'admin_master') {
                                    echo '<span class="admin-badge">Admin Master</span>';
                                } elseif ($cargo === 'gerente') {
                                    echo '<span class="gerente-badge">Gerente</span>';
                                } elseif ($cargo === 'funcionario') {
                                    echo '<span class="funcionario-badge">Funcionário</span>';
                                } else {
                                    echo '<span class="usuario-badge">Usuário</span>';
                                }
                                ?>
                            </td>
                            <td>
                                <a href="adm_editar_usuario.php?id=<?= $user['id'] ?>" class="btn-editar">Editar</a>
                                <a href="../backend/excluir_usuario.php?id=<?= $user['id'] ?>" class="btn-excluir" onclick="return confirm('Tem certeza que deseja excluir este usuário?');">Excluir</a>
                                <a href="historico_compras.php?id=<?= $user['id'] ?>" class="btn-historico">Histórico</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

        <!-- Paginação Usuários -->
        <div class="paginacao-container">
                <div class="paginacao">
                    <?php 
                    $inicio_usuarios = max(1, $pagina_usuarios - 2);
                    $fim_usuarios = min($totalPaginasUsuarios, $pagina_usuarios + 2);
                    
                    if ($inicio_usuarios > 1): ?>
                        <a href="?pagina_usuarios=1&pagina_logs=<?= $pagina_logs ?>" class="pagina-link">1</a>
                        <?php if ($inicio_usuarios > 2): ?>
                            <span class="pagina-link">...</span>
                        <?php endif; ?>
                    <?php endif; ?>
                    
                    <?php for ($i = $inicio_usuarios; $i <= $fim_usuarios; $i++): ?>
                        <a href="?pagina_usuarios=<?= $i ?>&pagina_logs=<?= $pagina_logs ?>" class="pagina-link <?= $i == $pagina_usuarios ? 'ativo' : '' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>
                    
                    <?php 
                    if ($fim_usuarios < $totalPaginasUsuarios): ?>
                        <?php if ($fim_usuarios < $totalPaginasUsuarios - 1): ?>
                            <span class="pagina-link">...</span>
                        <?php endif; ?>
                        <a href="?pagina_usuarios=<?= $totalPaginasUsuarios ?>&pagina_logs=<?= $pagina_logs ?>" class="pagina-link">
                            <?= $totalPaginasUsuarios ?>
                        </a>
                    <?php endif; ?>
                </div>
                
                <div class="paginacao-navegacao">
                    <?php if ($pagina_usuarios > 1): ?>
                        <a href="?pagina_usuarios=1&pagina_logs=<?= $pagina_logs ?>" class="pagina-link">
                            <i class="fas fa-angle-double-left"></i> Primeira
                        </a>
                        <a href="?pagina_usuarios=<?= $pagina_usuarios - 1 ?>&pagina_logs=<?= $pagina_logs ?>" class="pagina-link">
                            <i class="fas fa-angle-left"></i> Anterior
                        </a>
                    <?php endif; ?>
                    
                    <?php if ($pagina_usuarios < $totalPaginasUsuarios): ?>
                        <a href="?pagina_usuarios=<?= $pagina_usuarios + 1 ?>&pagina_logs=<?= $pagina_logs ?>" class="pagina-link">
                            Próxima <i class="fas fa-angle-right"></i>
                        </a>
                        <a href="?pagina_usuarios=<?= $totalPaginasUsuarios ?>&pagina_logs=<?= $pagina_logs ?>" class="pagina-link">
                            Última <i class="fas fa-angle-double-right"></i>
                        </a>
                    <?php endif; ?>
                </div>
                
                <div class="paginacao-info">
                    Página <?= $pagina_usuarios ?> de <?= $totalPaginasUsuarios ?> | Total de usuários: <?= $totalUsuarios ?>
                </div>
        </div>

        <!-- Seção: Logs -->
        <div class="linha-decorativa-adm">
            <span class="linha-texto-adm">LOGS</span>
        </div>
        <table class="user-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Usuário</th>
                    <th>Ação</th>
                    <th>Data e Hora</th>
                    <th>Cargo</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($log = $resultLogs->fetch_assoc()): ?>
                    <tr>
                        <td><?= $log['id'] ?></td>
                        <td><?= htmlspecialchars($log['nome_usuario'] ?? 'Desconhecido') ?></td>
                        <td><?= htmlspecialchars($log['acao']) ?></td>
                        <td><?= $log['data_hora'] ?></td>
                        <td>
                            <?php
                            $cargo = $log['cargo'] ?? '';

                            if ($cargo === 'admin_master') {
                                echo '<span class="admin-badge">Admin Master</span>';
                            } elseif ($cargo === 'gerente') {
                                echo '<span class="gerente-badge">Gerente</span>';
                            } elseif ($cargo === 'funcionario') {
                                echo '<span class="funcionario-badge">Funcionário</span>';
                            } else {
                                echo '<span class="usuario-badge">Usuário</span>';
                            }
                            ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>


        <!-- Paginação Logs -->
        <div class="paginacao-container">
            <div class="paginacao">
                <?php 
                $inicio_logs = max(1, $pagina_logs - 2);
                $fim_logs = min($totalPaginasLogs, $pagina_logs + 2);
                
                if ($inicio_logs > 1): ?>
                    <a href="?pagina_logs=1&pagina_usuarios=<?= $pagina_usuarios ?>" class="pagina-link">1</a>
                    <?php if ($inicio_logs > 2): ?>
                        <span class="pagina-link">...</span>
                    <?php endif; ?>
                <?php endif; ?>
                
                <?php for ($i = $inicio_logs; $i <= $fim_logs; $i++): ?>
                    <a href="?pagina_logs=<?= $i ?>&pagina_usuarios=<?= $pagina_usuarios ?>" class="pagina-link <?= $i == $pagina_logs ? 'ativo' : '' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
                
                <?php 
                if ($fim_logs < $totalPaginasLogs): ?>
                    <?php if ($fim_logs < $totalPaginasLogs - 1): ?>
                        <span class="pagina-link">...</span>
                    <?php endif; ?>
                    <a href="?pagina_logs=<?= $totalPaginasLogs ?>&pagina_usuarios=<?= $pagina_usuarios ?>" class="pagina-link">
                        <?= $totalPaginasLogs ?>
                    </a>
                <?php endif; ?>
            </div>
            
            <div class="paginacao-navegacao">
                <?php if ($pagina_logs > 1): ?>
                    <a href="?pagina_logs=1&pagina_usuarios=<?= $pagina_usuarios ?>" class="pagina-link">
                        <i class="fas fa-angle-double-left"></i> Primeira
                    </a>
                    <a href="?pagina_logs=<?= $pagina_logs - 1 ?>&pagina_usuarios=<?= $pagina_usuarios ?>" class="pagina-link">
                        <i class="fas fa-angle-left"></i> Anterior
                    </a>
                <?php endif; ?>
                
                <?php if ($pagina_logs < $totalPaginasLogs): ?>
                    <a href="?pagina_logs=<?= $pagina_logs + 1 ?>&pagina_usuarios=<?= $pagina_usuarios ?>" class="pagina-link">
                        Próxima <i class="fas fa-angle-right"></i>
                    </a>
                    <a href="?pagina_logs=<?= $totalPaginasLogs ?>&pagina_usuarios=<?= $pagina_usuarios ?>" class="pagina-link">
                        Última <i class="fas fa-angle-double-right"></i>
                    </a>
                <?php endif; ?>
            </div>
            
            <div class="paginacao-info">
                Página <?= $pagina_logs ?> de <?= $totalPaginasLogs ?> | Total de logs: <?= $totalLogs ?>
            </div>
        </div>

        <div class="linha-decorativa-adm"></div>
    </div>
</section>



<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Pizzas
const pizzaCtx = document.getElementById('pizzaChart').getContext('2d');
new Chart(pizzaCtx, {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($pizzaData, 'sabor')) ?>,
        datasets: [{
            label: 'Pizzas Vendidas',
            data: <?= json_encode(array_column($pizzaData, 'total')) ?>,
            backgroundColor: 'rgba(255, 159, 64, 0.7)',
            borderColor: 'rgba(255, 159, 64, 1)',
            borderWidth: 1,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                labels: {
                    color: '#ffffff' // Cor da legenda (ex: "Pizzas Vendidas")
                }
            },
        },
        scales: {
            x: {
                ticks: {
                    color: '#ffffff' // Cor dos rótulos no eixo X (nomes das pizzas)
                },
                grid: {
                    color: '#444444' // Cor da linha de grade vertical (opcional)
                }
            },
            y: {
                beginAtZero: true,
                ticks: {
                    color: '#ffffff' // Cor dos números no eixo Y
                },
                grid: {
                    color: '#444444' // Cor da linha de grade horizontal (opcional)
                }
            }
        }
    }
});

// Bebidas
const bebidaCtx = document.getElementById('bebidaChart').getContext('2d');
new Chart(bebidaCtx, {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($bebidaData, 'nome')) ?>,
        datasets: [{
            label: 'Bebidas Vendidas',
            data: <?= json_encode(array_column($bebidaData, 'total')) ?>,
            backgroundColor: 'rgba(54, 162, 235, 0.7)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                labels: {
                    color: '#ffffff' // Cor da legenda
                }
            },
        },
        scales: {
            x: {
                ticks: {
                    color: '#ffffff' // Cor dos rótulos no eixo X (nomes das bebidas)
                },
                grid: {
                    color: '#444444' // Cor da grade vertical
                }
            },
            y: {
                beginAtZero: true,
                ticks: {
                    color: '#ffffff' // Cor dos números no eixo Y
                },
                grid: {
                    color: '#444444' // Cor da grade horizontal
                }
            }
        }
    }
});

// Botão limpar melhorado - limpa o campo e recarrega mantendo a posição
document.getElementById('btn-limpar').addEventListener('click', function() {
    // Salva a posição atual
    sessionStorage.setItem('scrollPosition', window.pageYOffset);
    
    // Limpa o campo de busca
    document.getElementById('nome_busca').value = '';
    
    // Redireciona para limpar a busca
    window.location.href = window.location.pathname;
});

// Função adicional para melhorar a experiência - foco automático no campo após busca
<?php if (isset($_POST['buscar']) && !empty($nome)): ?>
document.addEventListener('DOMContentLoaded', function() {
    // Se houve uma busca, coloca o foco no campo para facilitar nova busca
    const campoBusca = document.getElementById('nome_busca');
    if (campoBusca) {
        campoBusca.focus();
        campoBusca.select(); // Seleciona o texto para facilitar nova digitação
    }
});
<?php endif; ?>
</script>

<?php include '../frontend/includes/footer.php';?>