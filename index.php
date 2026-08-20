<?php

include "infra/conexao.php";

$sql = "SELECT id, nome, email FROM usuarios ORDER BY id";
$resultado = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>CRUD de Usuários</title>
</head>

<body>

    <h1>Cadastro de Usuários</h1>

    <form method="POST" action="public/cadastrar.php">

        <label>Nome:</label>
        <input type="text" name="nome" required>

        <br><br>

        <label>E-mail:</label>
        <input type="email" name="email" required>

        <br><br>

        <button type="submit" name="cadastrar">
            Cadastrar
        </button>

    </form>

    <h2>Usuários cadastrados</h2>

    <table border="1">

        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>E-mail</th>
            <th>Ações</th>
        </tr>

        <?php 
            while ($usuarios = $resultado->fetch_assoc()) { ?>

            <tr>
                <td> <?= $usuarios['id'] ?> </td>
                <td> <?= $usuarios['nome'] ?> </td>
                <td>  <?= $usuarios['email'] ?> </td>
                  
                <td> 
                   
                    <a href="public/excluir.php?excluir=<?= $usuarios['id'] ?>"> Excluir</a>
                    <a href="public/editar.php?editar=<?= $usuarios['id'] ?>">| Editar</a>

                </td>
            </tr>
        <?php } ?>
    </table>

</body>

</html>