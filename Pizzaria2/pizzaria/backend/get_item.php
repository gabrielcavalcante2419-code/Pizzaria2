<?php
include 'conexao.php';

function getItem($tipo, $id) {
    global $conn;

    if ($tipo === 'pizza') {
        $query = $conn->prepare("SELECT * FROM sabores WHERE id = ?");
    } else {
        $query = $conn->prepare("SELECT * FROM bebidas WHERE id = ?");
    }

    $query->bind_param("i", $id);
    $query->execute();
    $resultado = $query->get_result();
    return $resultado->fetch_assoc();
}
