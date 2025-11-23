        <div id="accessibility-controls">
                <button onclick="ajustarFonte('aumentar')">A+</button>
                <button onclick="ajustarFonte('diminuir')">A-</button>
        </div>

        <!-- Rodapé -->
        <footer class="footer">
            <div class="footer-container">

                <div class="footer-info">
                    <h3>Pizzaria Lola & Cia</h3>
                    <p>Rua das Pizzas, 123 - Bairro Central</p>
                    <p>Telefone: (11) 98765-4321</p>
                </div>

                <div class="footer-social">
                    <a href="#" aria-label="Facebook" class="social-icon">📘</a>
                    <a href="#" aria-label="Instagram" class="social-icon">📸</a>
                    <a href="#" aria-label="WhatsApp" class="social-icon">📱</a>
                </div>

            </div>

            <div class="footer-copy">
                &copy; 2025 Pizzaria Lola & Cia. Todos os direitos reservados.
            </div>
            
        </footer>
    </main>
    
<script>
document.addEventListener("visibilitychange", function () {
    if (document.visibilityState === "hidden") {
        navigator.sendBeacon("/backend/helpers/log_saida.php");
    }
});
</script>


</body>
</html>