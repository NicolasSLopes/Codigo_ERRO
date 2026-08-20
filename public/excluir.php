<?php

include "../infra/conexao.php";


if (isset($_GET['excluir'])) {
    $id = $_GET['excluir'];

    if ($id === null) {
        die("ID não informado.");
    }

    $sql = "DELETE FROM usuarios WHERE id = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        die("Erro ao preparar a query: " . $conn->error);
    }

    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: ../index.php");
    exit;
}