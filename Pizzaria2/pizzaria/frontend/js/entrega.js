// Função para pegar parâmetro da URL
function getQueryParam(param) {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(param);
}

const etapas = ['Pedido Recebido', 'Preparando', 'A Caminho', 'Entregue'];
const tempos = [3, 4, 3]; // tempos simulados para cada etapa
const totalTime = tempos.reduce((a, b) => a + b, 0);
const entregador = "João Silva";

let currentStep = 0;
let intervalId;

const progressBar = document.getElementById('progressBar');
const stepStatus = document.getElementById('stepStatus');
const timeEstimate = document.getElementById('timeEstimate');
const deliveryName = document.getElementById('deliveryName');
const meuDiv = document.getElementById('meuDiv');
const noOrders = document.getElementById('noOrders');
const historyList = document.getElementById('historyList');

function salvarHistorico(historico) {
    localStorage.setItem('historicoPedidos', JSON.stringify(historico));
}

function carregarHistorico() {
    const data = localStorage.getItem('historicoPedidos');
    return data ? JSON.parse(data) : [];
}

function carregarHistoricoComItens() {
    const data = localStorage.getItem('historicoPedidosComItens');
    return data ? JSON.parse(data) : [];
}

function atualizarHistoricoNaTela() {
    const historico = carregarHistorico();
    const historicoComItens = carregarHistoricoComItens();
    historyList.innerHTML = '';

    if (historico.length === 0 && historicoComItens.length === 0) {
        historyList.innerHTML = '<p>Nenhum pedido no histórico.</p>';
        return;
    }

    historico.slice().reverse().forEach((item, index) => {
        const div = document.createElement('div');
        div.className = 'history-item';
        div.innerHTML = `
            <strong>Pedido ${historico.length - index} - ${item.status}</strong>
            <small>Iniciado em: ${item.inicio}</small><br/>
            <small>Finalizado em: ${item.fim || 'Em andamento'}</small>
            ${item.itens ? renderizarItensPedido(item.itens, item.total) : ''}
        `;
        historyList.appendChild(div);
    });

    historicoComItens.slice().reverse().forEach((pedido, index) => {
        const div = document.createElement('div');
        div.className = 'history-item';
        div.innerHTML = `
            <strong>Pedido sem acompanhamento - ${pedido.status}</strong>
            <small>Realizado em: ${pedido.data}</small>
            ${renderizarItensPedido(pedido.itens, pedido.total)}
        `;
        historyList.appendChild(div);
    });
}

function renderizarItensPedido(itens, total) {
    let itensHTML = '<div class="history-items-list">';
    for (const [nome, item] of Object.entries(itens)) {
        itensHTML += `
            <div class="history-item-product">
                ${nome} - ${item.quantity}x R$ ${item.price.toFixed(2)}
            </div>
        `;
    }
    itensHTML += `</div>
        <div class="history-total">Total: R$ ${total.toFixed(2)}</div>
    `;
    return itensHTML;
}

function mostrarAcompanhamento(show) {
    meuDiv.style.display = show ? 'block' : 'none';
    noOrders.style.display = show ? 'none' : 'block';
}

function iniciarAcompanhamento() {
    mostrarAcompanhamento(true);
    currentStep = 0;
    progressBar.style.width = '0%';
    stepStatus.textContent = `Status: ${etapas[currentStep]}`;
    deliveryName.textContent = `Entregador: ${entregador}`;
    timeEstimate.textContent = `Tempo estimado: ${totalTime} segundos (modo teste)`;

    localStorage.setItem('ultimoPedidoComAcompanhamento', 'true');

    const inicio = new Date().toLocaleString();
    const startTime = Date.now();
    localStorage.setItem('pedidoEmAndamento', JSON.stringify({
        startTime,
        etapaAtual: 0
    }));

    let historico = carregarHistorico();
    const historicoComItens = carregarHistoricoComItens();
    const ultimoPedidoSemAcompanhamento = historicoComItens[historicoComItens.length - 1];

    if (ultimoPedidoSemAcompanhamento &&
        (Date.now() - new Date(ultimoPedidoSemAcompanhamento.data).getTime()) < 60000) {
        const pedidoAtual = {
            status: etapas[0],
            inicio,
            fim: null,
            itens: ultimoPedidoSemAcompanhamento.itens,
            total: ultimoPedidoSemAcompanhamento.total,
            data: ultimoPedidoSemAcompanhamento.data
        };
        historico.push(pedidoAtual);
        historicoComItens.pop();
        localStorage.setItem('historicoPedidosComItens', JSON.stringify(historicoComItens));
    } else {
        historico.push({
            status: etapas[0],
            inicio,
            fim: null
        });
    }

    salvarHistorico(historico);
    atualizarHistoricoNaTela();

    let elapsed = 0;
    let etapaIndex = 0;

    intervalId = setInterval(() => {
        elapsed++;
        const percentual = (elapsed / totalTime) * 100;
        progressBar.style.width = percentual + '%';

        if (etapaIndex < tempos.length && elapsed >= tempos.slice(0, etapaIndex + 1).reduce((a, b) => a + b, 0)) {
            etapaIndex++;
            currentStep = etapaIndex;
            if (currentStep >= etapas.length) currentStep = etapas.length - 1;

            stepStatus.textContent = `Status: ${etapas[currentStep]}`;

            let historicoAtual = carregarHistorico();
            let pedido = historicoAtual[historicoAtual.length - 1];
            pedido.status = etapas[currentStep];

            if (currentStep === etapas.length - 1) {
                pedido.fim = new Date().toLocaleString();
                clearInterval(intervalId);
                intervalId = null;
                mostrarAcompanhamento(false);
                localStorage.removeItem('pedidoEmAndamento');
                localStorage.setItem('pedidoFinalizado', 'true');
            }

            salvarHistorico(historicoAtual);
            atualizarHistoricoNaTela();
        }
    }, 1000);
}

function retomarAcompanhamento(pedidoInfo) {
    mostrarAcompanhamento(true);

    const { startTime } = pedidoInfo;
    const tempoPassado = Math.floor((Date.now() - startTime) / 1000);
    let etapaIndex = 0;
    let tempoAcumulado = 0;

    for (let i = 0; i < tempos.length; i++) {
        tempoAcumulado += tempos[i];
        if (tempoPassado >= tempoAcumulado) {
            etapaIndex = i + 1;
        } else {
            break;
        }
    }

    if (etapaIndex >= etapas.length) {
        localStorage.removeItem('pedidoEmAndamento');
        mostrarAcompanhamento(false);
        return;
    }

    currentStep = etapaIndex;
    stepStatus.textContent = `Status: ${etapas[etapaIndex]}`;
    deliveryName.textContent = `Entregador: ${entregador}`;
    progressBar.style.width = `${(tempoPassado / totalTime) * 100}%`;
    timeEstimate.textContent = `Tempo estimado: ${totalTime - tempoPassado} segundos (modo teste)`;

    intervalId = setInterval(() => {
        const elapsed = Math.floor((Date.now() - startTime) / 1000);
        const percentual = (elapsed / totalTime) * 100;
        progressBar.style.width = percentual + '%';

        let novaEtapa = 0;
        let acc = 0;
        for (let i = 0; i < tempos.length; i++) {
            acc += tempos[i];
            if (elapsed >= acc) {
                novaEtapa = i + 1;
            }
        }

        if (novaEtapa !== currentStep && novaEtapa < etapas.length) {
            currentStep = novaEtapa;
            stepStatus.textContent = `Status: ${etapas[currentStep]}`;

            const historico = carregarHistorico();
            const pedido = historico[historico.length - 1];
            pedido.status = etapas[currentStep];

            if (currentStep === etapas.length - 1) {
                pedido.fim = new Date().toLocaleString();
                clearInterval(intervalId);
                intervalId = null;
                localStorage.removeItem('pedidoEmAndamento');
                localStorage.setItem('pedidoFinalizado', 'true');
                mostrarAcompanhamento(false);
            }

            salvarHistorico(historico);
            atualizarHistoricoNaTela();
        }
    }, 1000);
}

function limparHistorico() {
    localStorage.removeItem('historicoPedidos');
    localStorage.removeItem('historicoPedidosComItens');
    localStorage.removeItem('pedidoEmAndamento');
    localStorage.removeItem('pedidoFinalizado');
    localStorage.removeItem('ultimoPedidoComAcompanhamento');
    atualizarHistoricoNaTela();
    alert('Histórico apagado com sucesso!');
}

// Inicialização da tela
atualizarHistoricoNaTela();

const pedidoEmAndamento = JSON.parse(localStorage.getItem('pedidoEmAndamento'));
const startQuery = getQueryParam('start') === '1';
const ultimoPedidoFinalizado = localStorage.getItem('pedidoFinalizado') === 'true';

if (pedidoEmAndamento) {
    // Retomar o pedido atual em andamento
    retomarAcompanhamento(pedidoEmAndamento);
} else if (startQuery) {
    // Se tem start=1, quer iniciar novo pedido, então:
    // Remove a flag de finalizado para permitir o modal
    localStorage.removeItem('pedidoFinalizado');
    iniciarAcompanhamento();
} else {
    mostrarAcompanhamento(false);
}

