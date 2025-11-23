// Todos os dropdown (Carrinho e Usuario)
document.addEventListener('DOMContentLoaded', function () {
  const userButton = document.querySelector(".user-dropdown-btn");
  const userDropdown = document.getElementById("userDropdown");
  const cartToggle = document.getElementById('cart-toggle');
  const cartDropdown = document.querySelector('.cart-dropdown');
  const closeCart = document.querySelector('.close-cart');

  // Alternar visibilidade do dropdown do usuário
  if (userButton) {
    userButton.addEventListener("click", function (event) {
      event.stopPropagation(); // Impede que o clique propague
      userDropdown?.classList.toggle("show-dropdown");
    });
  }

  // Alternar visibilidade do carrinho
  if (cartToggle) {
    cartToggle.addEventListener('click', function (event) {
      event.stopPropagation();
      cartDropdown?.classList.toggle('open');
    });
  }

  // Fechar carrinho
  if (closeCart) {
    closeCart.addEventListener('click', function () {
      cartDropdown?.classList.remove('open');
    });
  }

  // Listener global para fechar dropdowns ao clicar fora
  document.addEventListener("click", function (event) {
    const isClickInsideUser = userButton?.contains(event.target) || userDropdown?.contains(event.target);
    const isClickInsideCart = cartToggle?.contains(event.target) || cartDropdown?.contains(event.target);

    if (!isClickInsideUser) {
      userDropdown?.classList.remove("show-dropdown");
    }

    if (!isClickInsideCart) {
      cartDropdown?.classList.remove("open");
    }
  });

  // Exemplo de adicionar item ao carrinho
  function addToCart(name, price) {
    // Implementação da lógica do carrinho aqui
    updateCartUI();
  }

  function updateCartUI() {
    // Atualizar contador e itens do carrinho
  }
});

// ========== MODO ESCURO ==========
document.getElementById("toggle-dark")?.addEventListener("click", () => {
  document.body.classList.toggle("dark");
});

// ========== AJUSTE DE FONTE GLOBAL ==========
function ajustarFonte(acao) {
  let html = document.documentElement;
  let tamanhoAtual = window.getComputedStyle(html).fontSize;

  // Convertendo o valor de font-size para número
  let tamanho = parseInt(tamanhoAtual);

  if (acao === 'aumentar') {
    tamanho += 2; // Aumenta a fonte base em 2px
  } else if (acao === 'diminuir') {
    tamanho -= 2; // Diminui a fonte base em 2px
  }

  // Aplicando o novo tamanho de fonte no <html>
  html.style.fontSize = tamanho + 'px';
}

function scrollToSection(id) {
  const target = document.getElementById(id);
  const yOffset = -100; // ajuste conforme a altura do header
  const y = target.getBoundingClientRect().top + window.pageYOffset + yOffset;

  window.scrollTo({ top: y, behavior: 'smooth' });
}


// Mostrar/ocultar senha do login, cadastro 
document.addEventListener("DOMContentLoaded", function () {
    // Seleciona qualquer botão com classe relacionada ao toggle de senha
    document.querySelectorAll(".toggle-senha-lg, .toggle-senha-rg, .toggle-senha-pf, .toggle-senha-pf-a").forEach(function (btn) {
        btn.addEventListener("click", function () {
            const inputId = this.getAttribute("data-target");
            const input = document.getElementById(inputId);

            if (input) {
                const isPassword = input.type === "password";
                input.type = isPassword ? "text" : "password";
                this.textContent = isPassword ? "🙈" : "👁️";
            }
        });
    });
});

window.addEventListener('beforeunload', function () {
  // Envia o log para o servidor sem interromper o fechamento da aba
  navigator.sendBeacon('log_saida.php');
});