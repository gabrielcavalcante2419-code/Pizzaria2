<?php
include 'conexao.php';

if (isset($_GET['id']) && isset($_GET['tipo'])) {
    $id = intval($_GET['id']);
    $tipo = $_GET['tipo'];

    // Define a tabela com base no tipo
    switch ($tipo) {
        case 'pizza':
            $tabela = 'sabores';
            break;
        case 'bebida':
            $tabela = 'bebidas';
            break;
        default:
            die("Tipo inválido.");
    }

    // Busca a imagem associada ao item
    $query = $conn->prepare("SELECT imagem FROM $tabela WHERE id = ?");
    $query->bind_param("i", $id);
    $query->execute();
    $result = $query->get_result();

    if ($row = $result->fetch_assoc()) {
        $imagem = $row['imagem'];
        if ($imagem && file_exists($imagem)) {
            unlink($imagem); // Remove o arquivo da pasta
        }
    }

    $query->close();

    // Exclui o item da tabela
    $delete = $conn->prepare("DELETE FROM $tabela WHERE id = ?");
    $delete->bind_param("i", $id);

    if ($delete->execute()) {
        header("Location: ../frontend/pizza_adm.php");
        exit();
    } else {
        echo "Erro ao excluir $tipo: " . $conn->error;
    }

    $delete->close();
} else {
    echo "Dados incompletos.";
}

$conn->close();
?>
