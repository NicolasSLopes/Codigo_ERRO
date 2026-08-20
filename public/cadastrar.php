<?php

include "../infra/conexao.php";

if (isset($_POST['cadastrar'])) {
    $nome = $_POST['nome'] ?? "";
    $email = $_POST['email'] ?? "";

    if ($nome === "" || $email === "") {
        die("Nome e e-mail são obrigatórios.");
    }

    $sql = "INSERT INTO usuarios (nome, email) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    
    if ($stmt === false) {
        die("Erro ao preparar a query: " . $conn->error);
    }

    $stmt->bind_param("ss", $nome, $email);
    $stmt->execute();

    header("Location: ../index.php");  
    exit;
}