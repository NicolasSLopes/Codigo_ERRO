<?php

include "../infra/conexao.php";

$id = $_GET['editar'] ?? null;

if ($id === null) {
    die("ID do usuário não informado.");
}

$sql = "SELECT id, nome, email
        FROM usuarios
        WHERE id = ?";

$stmt = $conn->prepare($sql);

if ($stmt === false) {
    die("Erro ao preparar a query: " . $conn->error);
}

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$usuario = $result->fetch_assoc();


if (!$usuario) {
    die("Usuário não encontrado.");
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cadastro</title>
</head>
<body>
    <h1>Editar Cadastro</h1>

    <form action="atualizar.php" method="POST">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($usuario['id']); ?>">

        <label for="nome">Nome do Usuario:</label>
        <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($usuario['nome']); ?>" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($usuario['email']); ?>" required>

        <button type="submit">Salvar Alterações</button>
        <a href="../index.php">Cancelar</a>
    </form>
</body>
</html>