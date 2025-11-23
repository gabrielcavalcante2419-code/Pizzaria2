<?php
session_start(); // Iniciar sessão para poder checar $_SESSION

// Incluir header conforme status do login
if (isset($_SESSION['usuario_id'])) {
    include('includes/header_logado.php');
} else {
    include('includes/header_deslogado.php');
}
?>

   <div class="map-container-2">
        <div class="map-container">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3676.2521199436487!2d-43.25612545929306!3d-22.867143136543472!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x997c03b24d186f%3A0xf3dd300862682520!2sUniversidade%20Augusto%20Motta%20-Unisuam%20(Bonsucesso%20)!5e0!3m2!1spt-BR!2sbr!4v1732564866083!5m2!1spt-BR!2sbr" 
             width="1400" height="800" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>  

<?php include '../frontend/includes/footer.php'; ?>
