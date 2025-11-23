let cart = {};
let cartTotal = 0;

// Referências aos elementos
const cartItemsElement = document.getElementById('cart-items');
const cartTotalElement = document.getElementById('cart-total');
const cartCountElement = document.getElementById('cart-count');
const cartCountText = document.getElementById('cart-count-text');
const emptyMessageElement = document.getElementById('cart-empty'); // Correto!

document.addEventListener('DOMContentLoaded', () => {
    // Recupera carrinho salvo do localStorage
    const savedCart = localStorage.getItem('cart');
    if (savedCart) {
        try {
            cart = JSON.parse(savedCart);
        } catch (e) {
            console.error("Erro ao carregar carrinho:", e);
            cart = {};
        }
    }

    updateCart();

    // Evento para todos os botões de adicionar ao carrinho
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', () => {
            const itemName = button.getAttribute('data-name');
            const groupName = button.getAttribute('data-group');

            // Caso seja uma pizza (tem grupo de tamanhos)
            if (groupName) {
                const selectedRadio = document.querySelector(`input[name="${groupName}"]:checked`);
                if (!selectedRadio) {
                    alert("Selecione um tamanho antes de adicionar ao carrinho.");
                    return;
                }

                const sizeValue = selectedRadio.value;
                const sizeLabel = selectedRadio.parentElement.textContent.trim().split('-')[0].trim();
                const price = parseFloat(sizeValue);

                if (isNaN(price)) {
                    alert("Erro ao ler o preço.");
                    return;
                }

                const finalName = `${itemName} - ${sizeLabel}`;
                addToCart(finalName, price);
            } 
            // Caso seja bebida
            else if (button.hasAttribute('data-price')) {
                const price = parseFloat(button.getAttribute('data-price'));
                if (isNaN(price)) {
                    alert("Erro ao ler o preço do item.");
                    return;
                }

                addToCart(itemName, price);
            } 
            // Redireciona não logado
            else {
                window.location.href = 'login.php';
            }
        });
    });

    // Botão de finalizar compra
    const checkoutBtn = document.getElementById('checkout-btn');
    if (checkoutBtn) {
        checkoutBtn.addEventListener('click', () => {
            if (Object.keys(cart).length === 0) {
                alert("Seu carrinho está vazio.");
                return;
            }
            window.location.href = "pagamento.php";
        });
    }
});

// Adiciona item ao carrinho
function addToCart(name, price) {
    name = name.trim();

    if (cart[name]) {
        cart[name].quantity += 1;
    } else {
        cart[name] = { price: price, quantity: 1 };
    }

    saveCart();
    updateCart();
}

// Remove item do carrinho
function removeFromCart(name) {
    if (cart[name]) {
        delete cart[name];
        saveCart();
        updateCart();
    }
}

// Atualiza a exibição do carrinho
function updateCart() {
    if (!cartItemsElement || !cartTotalElement || !cartCountElement || !cartCountText) return;

    cartItemsElement.innerHTML = '';
    let itemCount = 0;
    let total = 0;

    for (const [key, item] of Object.entries(cart)) {
        if (!item) continue;

        const itemTotal = item.price * item.quantity;

        const li = document.createElement('li');
        li.classList.add('cart-item');

        const itemText = document.createElement('span');
        itemText.textContent = `${key} - R$ ${item.price.toFixed(2)} x ${item.quantity} = R$ ${itemTotal.toFixed(2)}`;

        const removeBtn = document.createElement('button');
        removeBtn.classList.add('remove-item');
        removeBtn.setAttribute('data-name', key);
        removeBtn.textContent = 'Remover';
        removeBtn.addEventListener('click', () => removeFromCart(key));

        li.appendChild(itemText);
        li.appendChild(removeBtn);
        cartItemsElement.appendChild(li);

        itemCount += item.quantity;
        total += itemTotal;
    }

    cartTotal = total;
    cartTotalElement.textContent = cartTotal.toFixed(2);
    cartCountElement.textContent = itemCount;
    cartCountText.textContent = itemCount;

    // Mostra ou esconde a mensagem de carrinho vazio
    if (emptyMessageElement) {
        emptyMessageElement.style.display = itemCount === 0 ? 'block' : 'none';
    }
}

// Salva o carrinho no localStorage
function saveCart() {
    localStorage.setItem('cart', JSON.stringify(cart));
}

// Botão de remover tudo
const clearCartBtn = document.getElementById('clear-cart-btn');
if (clearCartBtn) {
    clearCartBtn.addEventListener('click', () => {
        if (confirm("Tem certeza que deseja remover todos os itens do carrinho?")) {
            cart = {};               // Limpa o objeto
            saveCart();             // Salva no localStorage
            updateCart();           // Atualiza a interface
        }
    });
}