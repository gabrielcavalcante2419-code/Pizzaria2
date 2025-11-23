// ========== ADICIONAR NOVO SABOR DE PIZZA ==========
document.getElementById('addSaborBtn')?.addEventListener('click', function () {
  const nomeSabor = document.getElementById('saborInput').value.trim();
  const precoSabor = document.getElementById('saborPreco').value.trim();
  const descricaoSabor = document.getElementById('saborDescricao').value.trim();
  const imagemInput = document.getElementById('saborImagem');
  const imagemArquivo = imagemInput.files[0];

  if (nomeSabor && precoSabor && descricaoSabor && imagemArquivo) {
    const imagemURL = URL.createObjectURL(imagemArquivo);
    const pizzaMenu = document.querySelector('.pizza-menu');

    const novoItem = document.createElement('div');
    novoItem.classList.add('pizza-item');
    novoItem.innerHTML = `
      <img src="${imagemURL}" alt="${nomeSabor}">
      <h2>R$ ${precoSabor}</h2>
      <h3>${nomeSabor}</h3>
      <p>${descricaoSabor}</p>
      <button class="add-to-cart" data-name="${nomeSabor}" data-price="${precoSabor}">Peça Agora</button>
    `;

    pizzaMenu.appendChild(novoItem);

    // Limpa os campos
    document.getElementById('saborInput').value = '';
    document.getElementById('saborPreco').value = '';
    document.getElementById('saborDescricao').value = '';
    document.getElementById('saborImagem').value = '';

    alert('Novo sabor adicionado com sucesso ao cardápio!');
  } else {
    alert('Por favor, preencha todos os campos e selecione uma imagem!');
  }
});

// Alternar campos entre pizza e bebida
function alternarCampos() {
    const tipo = document.getElementById("tipo").value;
    const pizzaCampos = document.getElementById("pizzaCampos");
    const bebidaCampos = document.getElementById("bebidaCampos");

    if (tipo === "pizza") {
        pizzaCampos.style.display = "block";
        bebidaCampos.style.display = "none";
    } else {
        pizzaCampos.style.display = "none";
        bebidaCampos.style.display = "block";
    }
}

document.addEventListener("DOMContentLoaded", () => {
    alternarCampos(); // Executa na carga da página

    const inputImagem = document.getElementById('imagemInput');
    const nomeArquivoSpan = document.getElementById('nomeArquivo');
    const previewImagem = document.getElementById('previewImagem');

    if (inputImagem && nomeArquivoSpan && previewImagem) {
        inputImagem.addEventListener('change', function () {
            const arquivo = this.files[0];
            const nomeArquivo = arquivo ? arquivo.name : 'Nenhum arquivo selecionado';
            nomeArquivoSpan.textContent = nomeArquivo;

            if (arquivo) {
                const url = URL.createObjectURL(arquivo);
                previewImagem.src = url;
                previewImagem.style.display = 'block';
            } else {
                previewImagem.style.display = 'none';
                previewImagem.src = '#';
            }
        });
    }
});

