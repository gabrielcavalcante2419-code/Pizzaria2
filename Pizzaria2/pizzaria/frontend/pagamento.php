<?php
$acesso_requerido = "logado";
include("../backend/verifica_acesso.php");


// Conecta ao banco
$host = "localhost";
$user = "root";
$pass = "";
$db = "pizzaria";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Erro na conexão com o banco: " . $conn->connect_error);
}

// Verifica se o usuário está logado e busca o endereço
$endereco_usuario = 'Endereço não cadastrado';
if (isset($_SESSION['usuario_id'])) {
    $usuario_id = $_SESSION['usuario_id'];
    $sql = "SELECT endereco, complemento, cep FROM usuarios WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    $stmt->bind_result($endereco, $complemento, $cep);
    if ($stmt->fetch()) {
        $endereco_usuario = $endereco;
        if (!empty($complemento)) {
            $endereco_usuario .= ", " . $complemento;
        }
        if (!empty($cep)) {
            $endereco_usuario .= " - CEP: " . $cep;
        }
    }
    $stmt->close();
}
$conn->close();

// Incluir header conforme status do login
if (isset($_SESSION['usuario_id'])) {
    include('includes/header_logado.php');
} else {
    include('includes/header_deslogado.php');
}
?>

<body>
    <div class="menu-section-pg">
        <div class="checkout-container">
            <div class="checkout-steps">
                <div class="step active">1. Carrinho</div>
                <div class="step active">2. Pagamento</div>
                <div class="step">3. Entrega</div>
            </div>

            <div class="payment-grid">
                <!-- Coluna 1: Resumo do pedido -->
                <div class="order-summary">
                    <h2><i class="fas fa-receipt"></i> Resumo do Pedido</h2>
                    <ul id="payment-cart-items" class="order-items">
                        <!-- Itens serão preenchidos via JS -->
                    </ul>

                    <div class="order-totals">
                        <div class="total-line">
                            <span>Subtotal:</span>
                            <span id="subtotal">R$ 0,00</span>
                        </div>
                        <div class="total-line">
                            <span>Taxa de Entrega:</span>
                            <span id="delivery-fee">R$ 5,00</span>
                        </div>
                        <div class="total-line grand-total">
                            <span>Total:</span>
                            <span id="payment-cart-total">R$ 0,00</span>
                        </div>
                    </div>

                    <div class="delivery-info">
                        <h3><i class="fas fa-map-marker-alt"></i> Endereço de Entrega</h3>

                        <p id="delivery-address"><?php echo htmlspecialchars($endereco_usuario); ?></p>

                        <button class="btn-edit" onclick="window.location.href='editar_perfil.php'">Editar
                            endereço</button>
                    </div>
                </div>

                <!-- Coluna 2: Formulário de pagamento -->
                <div class="payment-form-container">
                    <h1><i class="fas fa-credit-card"></i> Pagamento</h1>

                    <form id="payment-form" class="payment-form">
                        <div class="form-section">
                            <h2>Dados Pessoais</h2>
                            <div class="form-group">
                                <label for="cpf">CPF</label>
                                <input type="text" id="cpf" placeholder="000.000.000-00" required
                                    data-mask="000.000.000-00" class="form-control">
                            </div>
                            <div id="mensagemCPF"></div>
                        </div>

                        <div class="form-section">
                            <h2>Método de Pagamento</h2>

                            <div class="payment-methods">
                                <div class="payment-option">
                                    <input type="radio" id="method-card" name="payment-method" value="cartao" required>
                                    <label for="method-card">
                                        <i class="fab fa-cc-visa"></i>
                                        <i class="fab fa-cc-mastercard"></i>
                                        Cartão de Crédito
                                    </label>
                                </div>

                                <div class="payment-option">
                                    <input type="radio" id="method-pix" name="payment-method" value="pix">
                                    <label for="method-pix">
                                        <i class="fas fa-qrcode"></i> PIX
                                    </label>
                                </div>

                                <div class="payment-option">
                                    <input type="radio" id="method-money" name="payment-method" value="dinheiro">
                                    <label for="method-money">
                                        <i class="fas fa-money-bill-wave"></i> Dinheiro
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Seção dinâmica para cartão de crédito -->
                        <div id="card-info" class="form-section" style="display: none;">
                            <h2>Dados do Cartão</h2>

                            <div class="form-group">
                                <label for="card-number">Número do Cartão</label>
                                <input type="text" id="card-number" placeholder="0000 0000 0000 0000"
                                    data-mask="0000 0000 0000 0000" class="form-control">
                                <div class="card-icons">
                                    <i class="fab fa-cc-visa"></i>
                                    <i class="fab fa-cc-mastercard"></i>
                                    <i class="fab fa-cc-amex"></i>
                                    <i class="fab fa-cc-discover"></i>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="card-name">Nome no Cartão</label>
                                <input type="text" id="card-name" placeholder="Como está no cartão"
                                    class="form-control">
                            </div>

                            <div class="form-row">
                                <div class="form-group half-width">
                                    <label for="card-validity">Validade</label>
                                    <input type="text" id="card-validity" placeholder="MM/AA" data-mask="00/00"
                                        class="form-control">
                                </div>

                                <div class="form-group half-width">
                                    <label for="card-cvv">CVV</label>
                                    <input type="text" id="card-cvv" placeholder="000" data-mask="000"
                                        class="form-control">
                                    <span class="cvv-help" title="Código de 3 dígitos no verso do cartão">
                                        <i class="fas fa-question-circle"></i>
                                    </span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="card-installments">Parcelamento</label>
                                <select id="card-installments" class="form-control">
                                    <option value="1">1x de R$ 0,00 sem juros</option>
                                    <!-- Opções serão preenchidas via JS -->
                                </select>
                            </div>
                        </div>

                        <!-- Seção dinâmica para PIX -->
                        <div id="pix-info" class="form-section" style="display: none;">
                            <div class="pix-instructions">
                                <p><i class="fas fa-info-circle"></i> Ao confirmar o pedido, geraremos um QR Code para
                                    pagamento via PIX.</p>
                                <p>Você terá 30 minutos para realizar o pagamento.</p>
                            </div>
                        </div>

                        <!-- Seção dinâmica para dinheiro -->
                        <div id="money-info" class="form-section" style="display: none;">
                            <div class="form-group">
                                <label for="money-change">Troco para</label>
                                <input type="text" id="money-change" placeholder="Digite o valor (opcional)"
                                    data-mask="currency" class="form-control">
                            </div>
                            <div class="money-instructions">
                                <p><i class="fas fa-info-circle"></i> O troco será entregue junto com seu pedido.</p>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn-back" onclick="window.history.back()">
                                <i class="fas fa-arrow-left"></i> Voltar
                            </button>
                            <button type="submit" id="pay-btn" class="btn-pay">
                                <i class="fas fa-lock"></i> Confirmar Pagamento
                            </button>
                        </div>

                        <div class="payment-security">
                            <p><i class="fas fa-lock"></i> Ambiente seguro. Seus dados estão protegidos.</p>
                            <div class="security-badges">
                                <img src="../frontend/images/ssl-secure.png" alt="SSL Secure">
                                <img src="../frontend/images/pci-compliant.png" alt="PCI Compliant">
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <a href="../frontend/cardapio.php" class="back-btn">Cancelar</a>

        </div>

        <!-- Modal de confirmação -->
        <div id="payment-modal" class="modal">
            <div class="modal-content">
                <div id="payment-success" style="display: none;">
                    <div class="success-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h2>Pagamento Aprovado!</h2>
                    <p>Seu pedido #<span id="order-number">12345</span> foi confirmado com sucesso.</p>

                    <div id="pix-qrcode-container" style="display: none;">
                        <h3>Pague com PIX</h3>
                        <div id="pix-qrcode"></div>
                        <p>Valor: R$ <span id="pix-amount">0,00</span></p>
                        <button class="btn-copy-pix" onclick="copyPixCode()">
                            <i class="fas fa-copy"></i> Copiar Código PIX
                        </button>
                    </div>

                    <div class="order-details">
                        <p>Tempo estimado de entrega: <strong>40-60 minutos</strong></p>
                        <p>Forma de pagamento: <strong id="payment-method-used">Cartão de Crédito</strong></p>
                    </div>

                    <div class="modal-actions">
                        <button class="btn-track" onclick="window.location.href='entrega.php?start=1'">
                            <i class="fas fa-map-marked-alt"></i> Acompanhar Pedido
                        </button>
                    </div>
                </div>

                <div id="payment-processing" style="display: none;">
                    <div class="loading-spinner">
                        <div class="spinner"></div>
                    </div>
                    <h2>Processando pagamento...</h2>
                    <p>Por favor, aguarde enquanto validamos suas informações.</p>
                </div>
            </div>
        </div>
    </div>
</body>

<script src="../frontend/js/pagamento.js" defer></script>

<?php include '../frontend/includes/footer.php'; ?>