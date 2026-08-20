<?php

    include "../infra/conexao.php";

    $id = $_POST['id'] ?? null;
    $nome = $_POST['nome'] ?? "";
    $email = $_POST['email'] ?? ""; 

    if ($id === null || $nome === "" || $email === "" ) {
        die("Todos os dados são obrigatórios.");
    }

    $sql = "UPDATE usuarios 
            SET nome = ?, email = ? 
            WHERE id = ?";

    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        die("Erro ao preparar a query: " . $conn->error);
    }

    $stmt->bind_param("ssi", $nome, $email, $id);
    $stmt->execute();

    header("Location: ../index.php");
    exit;


