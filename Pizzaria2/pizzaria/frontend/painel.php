<?php require_once("../backend/protege.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Painel do Usuário</title>
    <link rel="stylesheet" href="css/darkmode.css">
</head>
<body>
    <h2>Bem-vindo, <?php echo $_SESSION['usuario_nome']; ?>!</h2>
    <p>Você está logado com sucesso.</p>
    <p><a href="logout.php">Sair</a></p>
    <script src="js/darkmode.js" defer></script>
</body>
</html>