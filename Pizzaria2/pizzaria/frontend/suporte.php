<?php
$acesso_requerido = "logado";
include("../backend/verifica_acesso.php");
include('includes/header_logado.php');
?>

    <!-- Seção de Suporte -->
    <main class="support-container">
        <!-- Formulário de Suporte -->
        <section class="support-form">
            <h2>Entre em Contato</h2>
            <form action="#" method="POST">
                <label for="name">Nome</label>
                <input type="text" id="name" name="name" placeholder="Seu nome completo" required>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="seuemail@exemplo.com" required>

                <label for="topic">Assunto</label>
                <input type="email" id="email" name="email" placeholder="Qual o assunto ?" required>

                <label for="message">Mensagem</label>
                <textarea id="message" name="message" rows="6" placeholder="Digite sua mensagem..." required></textarea>

                <button type="submit">Enviar Mensagem</button>
            </form>
        </section>

        <!-- Informações de Contato -->
        <aside class="contact-info">
            <h2>Informações de Contato</h2>
            <p>Nosso time de suporte está disponível de Segunda a Sexta, das 9h às 18h.</p>
            <p><strong>Telefone:</strong> (11) 1234-5678</p>
            <p><strong>Email:</strong> suporte@pizzaria.com</p>
            <p><strong>Endereço:</strong> Rua da Pizza, 101 - São Paulo, SP</p>

            <h3>Siga-nos</h3>
            <div class="social-icons">
                <a href="#"><i class="fa-brands fa-facebook"></i></a>
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                <a href="#"><i class="fa-brands fa-twitter"></i></a>
            </div>
        </aside>
    </main>

<?php include '../frontend/includes/footer.php'; ?>