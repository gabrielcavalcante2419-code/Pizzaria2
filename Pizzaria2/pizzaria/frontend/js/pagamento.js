document.addEventListener('DOMContentLoaded', () => {
    // Elementos do DOM
    const paymentCartItems = document.getElementById('payment-cart-items');
    const paymentCartTotal = document.getElementById('payment-cart-total');
    const subtotalElement = document.getElementById('subtotal');
    const deliveryFeeElement = document.getElementById('delivery-fee');
    const cardInfo = document.getElementById('card-info');
    const pixInfo = document.getElementById('pix-info');
    const moneyInfo = document.getElementById('money-info');
    const paymentForm = document.getElementById('payment-form');
    const paymentModal = document.getElementById('payment-modal');
    const paymentSuccess = document.getElementById('payment-success');
    const paymentProcessing = document.getElementById('payment-processing');
    const paymentMethodUsed = document.getElementById('payment-method-used');
    const orderNumberElement = document.getElementById('order-number');
    const pixQrcodeContainer = document.getElementById('pix-qrcode-container');
    const pixAmountElement = document.getElementById('pix-amount');
    const cardInstallments = document.getElementById('card-installments');

    // Taxa de entrega fixa
    const DELIVERY_FEE = 5.00;

    // Máscaras para os campos
    if (window.IMask) {
        // CPF
        IMask(document.getElementById('cpf'), {
            mask: '000.000.000-00'
        });

        // Número do cartão
        IMask(document.getElementById('card-number'), {
            mask: '0000 0000 0000 0000'
        });

        // Validade do cartão
        IMask(document.getElementById('card-validity'), {
            mask: 'MM/AA',
            blocks: {
                MM: {
                    mask: IMask.MaskedRange,
                    from: 1,
                    to: 12
                },
                AA: {
                    mask: IMask.MaskedRange,
                    from: 0,
                    to: 99
                }
            }
        });

        // CVV
        IMask(document.getElementById('card-cvv'), {
            mask: '000'
        });

        // Troco para dinheiro
        IMask(document.getElementById('money-change'), {
            mask: 'R$ num',
            blocks: {
                num: {
                    mask: Number,
                    thousandsSeparator: '.',
                    radix: ',',
                    scale: 2,
                    padFractionalZeros: true
                }
            }
        });
    }

    // 1. Carregar carrinho e calcular totais
    const savedCart = localStorage.getItem('cart');
    if (!savedCart || Object.keys(JSON.parse(savedCart)).length === 0) {
        paymentCartItems.innerHTML = '<li class="empty-cart">Seu carrinho está vazio.</li>';
        return;
    }

    const cart = JSON.parse(savedCart);
    let subtotal = 0;

    // Limpa os itens existentes
    paymentCartItems.innerHTML = '';

    // Adiciona cada item do carrinho
    for (const [key, item] of Object.entries(cart)) {
        const li = document.createElement('li');
        li.className = 'order-item';
        
        const itemTotal = item.price * item.quantity;
        li.innerHTML = `
            <span class="item-name">${key}</span>
            <span class="item-price">R$ ${item.price.toFixed(2)}</span>
            <span class="item-quantity">x ${item.quantity}</span>
            <span class="item-total">R$ ${itemTotal.toFixed(2)}</span>
        `;
        
        paymentCartItems.appendChild(li);
        subtotal += itemTotal;
    }

    // Atualiza os totais
    subtotalElement.textContent = `R$ ${subtotal.toFixed(2)}`;
    deliveryFeeElement.textContent = `R$ ${DELIVERY_FEE.toFixed(2)}`;
    paymentCartTotal.textContent = `R$ ${(subtotal + DELIVERY_FEE).toFixed(2)}`;

    // Atualiza opções de parcelamento
    updateInstallments(subtotal + DELIVERY_FEE);

    // 2. Mostrar/esconder campos de acordo com o método de pagamento
    document.querySelectorAll('input[name="payment-method"]').forEach(radio => {
        radio.addEventListener('change', (e) => {
            cardInfo.style.display = 'none';
            pixInfo.style.display = 'none';
            moneyInfo.style.display = 'none';

            switch(e.target.value) {
                case 'cartao':
                    cardInfo.style.display = 'block';
                    break;
                case 'pix':
                    pixInfo.style.display = 'block';
                    break;
                case 'dinheiro':
                    moneyInfo.style.display = 'block';
                    break;
            }
        });
    });

    // 3. Submeter o pagamento
    paymentForm.addEventListener('submit', (e) => {
        e.preventDefault();

        // Validação do CPF
        const cpfInput = document.getElementById('cpf').value.trim();
        const cpf = cpfInput.replace(/\D/g, ''); // Remove tudo que não for número

        if (cpf.length !== 11) {
            alert("CPF inválido. Digite um CPF válido com 11 números.");
            return;
        }

        // Validação do método de pagamento
        const paymentMethod = document.querySelector('input[name="payment-method"]:checked');
        
        if (!paymentMethod) {
            alert("Selecione uma forma de pagamento.");
            return;
        }

        // Validações específicas para cada método
        switch(paymentMethod.value) {
            case 'cartao':
                const cardNumber = document.getElementById('card-number').value.replace(/\s/g, '');
                const cardName = document.getElementById('card-name').value.trim();
                const cardValidity = document.getElementById('card-validity').value.trim();
                const cardCvv = document.getElementById('card-cvv').value.trim();

                if (!cardNumber || cardNumber.length !== 16) {
                    alert("Número do cartão inválido. Deve conter 16 dígitos.");
                    return;
                }

                if (!cardName) {
                    alert("Digite o nome como consta no cartão.");
                    return;
                }

                if (!cardValidity || !/^\d{2}\/\d{2}$/.test(cardValidity)) {
                    alert("Validade inválida. Use o formato MM/AA.");
                    return;
                }

                if (!cardCvv || cardCvv.length !== 3) {
                    alert("CVV inválido. Deve conter 3 dígitos.");
                    return;
                }
                break;

            case 'dinheiro':
                const moneyChange = document.getElementById('money-change').value.trim();
                if (moneyChange) {
                    const changeValue = parseFloat(moneyChange.replace('R$ ', '').replace('.', '').replace(',', '.'));
                    const total = subtotal + DELIVERY_FEE;
                    
                    if (changeValue < total) {
                        alert(`O valor para troco deve ser maior ou igual ao total do pedido (R$ ${total.toFixed(2)}).`);
                        return;
                    }
                }
                break;
        }

        // Mostrar modal de processamento
        paymentModal.style.display = 'flex';
        paymentProcessing.style.display = 'block';

        // Enviar os itens do carrinho para o backend antes de limpar
        enviarPedidoParaBackend(cart, subtotal + DELIVERY_FEE, paymentMethod.value, cpf);

        // Simular processamento do pagamento (2 segundos)
        setTimeout(() => {
            paymentProcessing.style.display = 'none';
            paymentSuccess.style.display = 'block';

            // Definir detalhes do pedido
            const orderNumber = Math.floor(10000 + Math.random() * 90000);
            orderNumberElement.textContent = orderNumber;

            // Mostrar informações específicas do método de pagamento
            switch(paymentMethod.value) {
                case 'cartao':
                    paymentMethodUsed.textContent = 'Cartão de Crédito';
                    pixQrcodeContainer.style.display = 'none';
                    break;
                case 'pix':
                    paymentMethodUsed.textContent = 'PIX';
                    pixQrcodeContainer.style.display = 'block';
                    pixAmountElement.textContent = (subtotal + DELIVERY_FEE).toFixed(2);
                    break;
                case 'dinheiro':
                    paymentMethodUsed.textContent = 'Dinheiro';
                    pixQrcodeContainer.style.display = 'none';
                    break;
            }

            // Limpar o carrinho
            localStorage.removeItem('cart');
        }, 2000);
    });

    // Função para enviar pedido ao backend
    function enviarPedidoParaBackend(cart, total, metodoPagamento, cpf) {
        fetch('../backend/salvar_pedido.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                cpf: cpf,
                total: total,
                metodo: metodoPagamento,
                itens: cart
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.sucesso) {
                console.log("Pedido salvo com sucesso no banco de dados!");
            } else {
                console.error("Erro ao salvar pedido:", data.erro);
            }
        })
        .catch(err => {
            console.error("Erro ao enviar pedido:", err);
        });
    }

    // Função para atualizar opções de parcelamento
    function updateInstallments(total) {
        // Limpa as opções existentes
        cardInstallments.innerHTML = '';

        // Máximo de 12 parcelas ou até o valor mínimo de R$ 10,00 por parcela
        const maxInstallments = Math.min(12, Math.floor(total / 10));
        
        for (let i = 1; i <= maxInstallments; i++) {
            const option = document.createElement('option');
            const installmentValue = total / i;
            
            if (i === 1) {
                option.textContent = `À vista - R$ ${total.toFixed(2)}`;
            } else {
                option.textContent = `${i}x de R$ ${installmentValue.toFixed(2)} sem juros`;
            }
            
            option.value = i;
            cardInstallments.appendChild(option);
        }
    }

    // Função para copiar código PIX (simulada)
    window.copyPixCode = function() {
        // Simula a cópia de um código PIX
        alert("Código PIX copiado para a área de transferência!");
    };
});

document.addEventListener("DOMContentLoaded", function () {
    const cpfInput = document.getElementById("cpf");

    cpfInput.addEventListener("input", function () {
        const cpfNumeros = this.value.replace(/\D/g, ''); // remove tudo que não for número

        if (cpfNumeros.length === 11) {
            verificarCPF(this.value);
        } else {
            document.getElementById("mensagemCPF").innerText = ""; // limpa mensagem se apagar
        }
    });
});

function verificarCPF(cpf) {
    fetch("../backend/verificar_cpf.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded",
        },
        body: "cpf=" + encodeURIComponent(cpf)
    })
    .then(response => response.json())
    .then(data => {
        const msgDiv = document.getElementById("mensagemCPF");
        if (data.sucesso) {
            msgDiv.innerText = "CPF encontrado no sistema.";
            msgDiv.style.color = "green";
        } else {
            msgDiv.innerText = "CPF não encontrado!";
            msgDiv.style.color = "red";
        }
    })
    .catch(error => {
        console.error("Erro:", error);
    });
}
