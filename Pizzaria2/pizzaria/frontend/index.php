<?php
session_start(); // Iniciar sessão para poder checar $_SESSION

// Incluir header conforme status do login
if (isset($_SESSION['usuario_id'])) {
    include('includes/header_logado.php');
} else {
    include('includes/header_deslogado.php');
}
?>

<body>
    <!-- Conteúdo Principal -->
    <main>
        <div class="menu-section-home">
            <section class="main-content-home">
                <div class="text-content-home">
                    <h1>Peça sua Pizza</h1>
                    <p>Clicando aque vai te levar para o cardapio das melhores pizza que nos temos, caso deseje montar
                        sua pizza havera um botao para poder montar sua pizza. </p>
                    <a href="/pizzaria/frontend/cardapio_publico.php">
                        <button class="order-button-home">Peça Agora</button>
                    </a>
                </div>
            </section>
        </div>
    </main>

<script>
    window.addEventListener("beforeunload", function () {
        // Usa sendBeacon para garantir que o log seja enviado mesmo na saída
        navigator.sendBeacon("../backend/helpers/log_saida.php");
    });
</script>

<?php include '../frontend/includes/footer.php'; ?>