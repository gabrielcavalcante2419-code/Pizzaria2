<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food & Pizzaria</title>
    <link rel="stylesheet" href="../frontend/css/darkmode.css">
    <link rel="stylesheet" href="../frontend/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <script src="https://kit.fontawesome.com/cf92151caf.js" crossorigin="anonymous"></script>
    <script src="../frontend/js/script.js" defer></script>
    <script src="../frontend/js/darkmode.js" defer></script>
    <script src="../frontend/js/carrinho.js" defer></script>
</head>

<body>
    <header>
        <div class="header-main">
            <a href="index.php" class="logo">
                <img src="../frontend/img/logo-pizzaria.png" alt="Logo Food & Pizzaria">
                <span class="logo-text">Pizzaria Lola</span>
            </a>
            <nav>
                <ul>
                    <li><a href="../frontend/index.php">Início</a></li>
                    <li><a href="../frontend/cardapio.php">Cardápio</a></li>
                    <li><a href="../frontend/mapa.php">Mapa</a></li>
                    <li><a href="../frontend/entrega.php">Entrega</a></li>

                    <!-- Ir para tela do Gerente-->
                    <?php
                    $cargo = $_SESSION['usuario_cargo'] ?? '';
                    $permitidos = ['admin_master', 'gerente'];
                    if (in_array($cargo, $permitidos)):
                    ?>
                        <li><a href="../frontend/gerente.php">Gerente</a></li>
                    <?php endif; ?>

                    <!-- Ir para tela de log -->
                    <?php
                    $cargo = $_SESSION['usuario_cargo'] ?? '';
                    if ($cargo === 'admin_master'):
                    ?>
                        <li><a href="../frontend/adm.php">Adm</a></li>
                    <?php endif; ?>

                    <!-- Carrinho -->
                    <li class="cart-dropdown">
                        <button id="cart-toggle" class="cart-toggle" aria-label="Abrir carrinho">
                            <i class="fa-solid fa-cart-shopping cart-icon"></i>
                            <span id="cart-count" class="cart-badge">0</span>
                        </button>
                        <div id="cart" class="cart-dropdown-content">
                            <div class="cart-header">
                                <h3 class="cart-title">Seu Carrinho (<span id="cart-count-text">0</span>)</h3>
                                <button class="close-cart" aria-label="Fechar carrinho">&times;</button>
                            </div>
                            <div class="cart-body">
                                <ul id="cart-items" class="cart-items-list"></ul>
                                <div class="cart-empty" id="cart-empty">
                                    <i class="fa-solid fa-basket-shopping"></i>
                                    <p>Seu carrinho está vazio</p>
                                </div>
                            </div>
                            <div class="cart-footer">
                                <div class="cart-summary">
                                    <p>Total: R$ <span id="cart-total">0.00</span></p>
                                </div>
                                <div class="cart-buttons">
                                    <button class="checkout-btn" id="checkout-btn">
                                        Finalizar Pedido
                                    </button>
                                    <button class="apagar-tudo-btn" id="clear-cart-btn">
                                        Remover Tudo
                                    </button>
                                </div>
                            </div>
                        </div>
                    </li>

                   <!-- Menu do usuário -->
                    <li class="user-menu">
                        <button onclick="toggleUserDropdown()" class="user-dropdown-btn">
                            <i class="fa-solid fa-circle-user fa-2x user-icon"></i>
                        </button>
                        <div class="dropdown-content-usr" id="userDropdown">
                            <div class="user-info">
                                <?php
                                    $fotoPadrao = '../imagens_usuarios/foto_padrao.jpg';
                                    $fotoUsuario = isset($_SESSION['usuario_foto']) && $_SESSION['usuario_foto'] !== '' 
                                        ? '../imagens_usuarios/' . $_SESSION['usuario_foto'] 
                                        : $fotoPadrao;
                                ?>
                                <img src="<?= htmlspecialchars($fotoUsuario) ?>" alt="Foto do Usuário" class="user-photo">

                                <strong><?= htmlspecialchars($_SESSION['usuario_nome'] ?? 'Usuário') ?></strong><br>

                                <?php
                                    $nomesCargo = [
                                        'admin_master' => 'Admin',
                                        'gerente' => 'Gerente',
                                        'funcionario' => 'Funcionário'
                                    ];

                                    if (!empty($_SESSION['usuario_cargo']) && $_SESSION['usuario_cargo'] !== 'usuario') {
                                        $cargo = $_SESSION['usuario_cargo'];
                                        $cargo_formatado = $nomesCargo[$cargo] ?? ucfirst($cargo);
                                        echo "<span class='{$cargo}-user'>" . htmlspecialchars($cargo_formatado) . "</span>";
                                    }
                                ?>

                                <small>@<?= htmlspecialchars($_SESSION['usuario_login'] ?? 'usuario') ?></small><br>
                            </div>
                            <a href="editar_perfil.php"><i class="fa fa-user"></i> Editar Perfil</a>
                            <a href="suporte.php"><i class="fa fa-headset"></i> Suporte</a>
                            <a href="../backend/logout.php"><i class="fa fa-sign-out-alt"></i> Sair</a>
                        </div>
                    </li>
                </ul>
            </nav>
        </div>
    </header>