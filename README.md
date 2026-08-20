## Erros corrigidos

- Correção da falta de ponto e vírgula em `die("Erro na conexão: " . $conn->connect_error);`.
- Correção da falta de ponto e vírgula em `bind_param("ssi", $nome, $email, $id);`.
- Correção da falta de ponto e vírgula em `$resultado = $conn->query($sql);`.
- Correção do `header("Location: index.php")` e `exit;` após cadastro, edição e exclusão.
- Correção do `UPDATE` para usar `?` corretamente com `bind_param("ssi", $nome, $email, $id)`.
- Correção da consulta de listagem para não deixar a variável `$resultado` vazia ou com erro.
- Ajuste do botão `Editar` para carregar os dados do usuário e enviar o `POST` correto.
